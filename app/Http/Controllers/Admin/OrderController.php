<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartEnquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\CreateOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Orders List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $request->validate([
            'q' => 'nullable|string|max:150',
            'status' => 'nullable|string|max:40',
            'date' => 'nullable|date_format:Y-m-d',
            'source' => 'nullable|in:website,whatsapp,phone,walk-in']);
        $orders = Order::query()
            ->when($request->filled('source'), fn ($query) => $query->where('source', $request->source))
            ->when($request->filled('date'), function ($query) use ($request) {
                $day = Carbon::createFromFormat('!Y-m-d', $request->date, 'Asia/Kolkata');

                $query->where('created_at', '>=', $day->copy()->utc())->where('created_at', '<', $day->copy()->addDay()->utc());
            })
            ->withCount('items')
            ->when(
                $request->filled('q'),
                function ($query) use ($request) {

                    $search = trim(
                        (string) $request->q
                    );

                    $query->where(
                        function ($query) use ($search) {

                            $query
                                ->where(
                                    'order_number',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'customer_name',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'phone',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    );
                }
            )
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where(
                    'status',
                    $request->status
                )
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'admin.orders.index',
            compact('orders')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Order Detail
    |--------------------------------------------------------------------------
    */

    public function show(Order $order): View
    {
        $order->load([
            'items.product',
            'items.variant',
        ]);

        return view(
            'admin.orders.show',
            [
                'order' => $order,
                'history' => DB::table('order_histories')->where('order_id', $order->id)->orderByDesc('id')->get()]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Order Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $status = $request->validate(['status' => 'required|in:payment_pending,pending,awaiting_confirmation,confirmed,processing,ready_for_pickup,out_for_delivery,delivered,cancelled'])['status'];
        DB::transaction(function () use ($order, $status): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($status === $order->status) {
                return;
            }
            if (($status === 'payment_pending' && $order->payment_method !== 'razorpay') || ($status === 'awaiting_confirmation' && $order->payment_method !== 'whatsapp')) {
                throw ValidationException::withMessages(['status' => 'This status is unavailable for this order method.']);
            }
            $unreserved = ['awaiting_confirmation', 'cancelled'];
            $release = in_array($status, $unreserved, true);
            $enquiryOrder = config('services.quote_only') && $order->payment_method === 'manual';
            if (! $enquiryOrder && $release !== in_array($order->status, $unreserved, true)) {
                foreach ($order->items as $item) {
                    $stock = $item->variant_name !== null ? ProductVariant::lockForUpdate()->find($item->product_variant_id) : Product::lockForUpdate()->find($item->product_id);
                    if (! $stock && ! $release) {
                        throw ValidationException::withMessages(['status' => 'Product no longer available: '.$item->product_name]);
                    }
                    if (! $stock || ($stock instanceof Product && ! $stock->manage_stock)) {
                        continue;
                    }
                    if (! $release && $stock->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages(['status' => 'Insufficient stock for '.$item->product_name]);
                    }
                    if ($release) {
                        $stock->increment('stock_quantity', $item->quantity);
                    } else {
                        $stock->decrement('stock_quantity', $item->quantity);
                    }
                }
            }
            $order->update([
                'status' => $status,
                'stock_restored_at' => $status === 'cancelled' ? now() : null]);
            $order->recordEvent('Status: '.$status);
        }, 3);

        return back()->with('success', 'Order status updated successfully.');
    }

    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['payment_status' => 'required|in:pending,paid,failed,refunded']);
        DB::transaction(function () use ($data, $order): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $order->update($data);
            $order->recordEvent('Payment: '.$data['payment_status']);
        });

        return back()->with('success', 'Payment status updated successfully.');
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone' => ['required', 'regex:/^\+?\d{10,13}$/'],
            'address_line1' => 'required|string|max:500',
            'customer_note' => 'nullable|string|max:500',
            'delivery_charge' => 'required|numeric|min:0|max:99999|decimal:0,2']);
        DB::transaction(function () use ($data, $order): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->payment_method === 'razorpay' && (float) $data['delivery_charge'] !== (float) $order->delivery_charge) {
                throw ValidationException::withMessages(['delivery_charge' => 'Cannot change the amount on a Razorpay order.']);
            }
            $order->update([...$data,
                'total' => $order->subtotal + $data['delivery_charge'] - $order->discount]);
            $order->recordEvent('Details updated. Delivery ₹'.$order->delivery_charge);
        });

        return back()->with('success', 'Details saved.');
    }

    public function create(?CartEnquiry $enquiry = null): View|RedirectResponse
    {
        if ($enquiry && ! $enquiry->canConvert()) {
            return to_route('admin.enquiries.index')->withErrors(['enquiry' => 'This enquiry is cancelled or already converted.']);
        }

        $lines = $enquiry ? collect($enquiry->items)->map(fn (array $item): array => [
            'product' => $item['product_id'].':'.($item['variant_id'] ?? 0),
            'quantity' => $item['quantity'],
        ])->all() : [[]];
        $products = Product::where('status', true)->with(['variants' => fn ($query) => $query->where('status', true)])->orderBy('name')->get();

        $requested = collect($enquiry?->items)->map(fn (array $item): array => [
            'label' => $item['name'].(empty($item['variant_name']) ? '' : ' ('.$item['variant_name'].')').' × '.$item['quantity'],
            'available' => ($product = $products->firstWhere('id', $item['product_id']))
                && (empty($item['variant_id']) || $product->variants->contains('id', $item['variant_id'])),
        ]);

        return view('admin.orders.create', compact('products', 'enquiry', 'lines', 'requested'));
    }

    public function store(Request $request, CreateOrder $creator, ?CartEnquiry $enquiry = null): RedirectResponse
    {
        $data = $request->validate([
            'source' => $enquiry ? 'required|in:whatsapp' : 'required|in:whatsapp,phone,walk-in',
            'submission_id' => 'required|uuid',
            'customer_name' => 'required|string|max:150',
            'phone' => ['required', 'regex:/^\+?\d{10,13}$/'],
            'delivery_method' => 'required|in:pickup,delivery',
            'address_line1' => 'nullable|required_if:delivery_method,delivery|string|max:500',
            'delivery_charge' => 'required|numeric|min:0|max:99999|decimal:0,2',
            'items' => 'required|array|min:1|max:100',
            'items.*.product' => ['required', 'distinct', 'regex:/^\d+:\d+$/'],
            'items.*.unit_price' => 'required|numeric|min:0.01|max:99999|decimal:0,2',
            'items.*.quantity' => 'required|integer|min:1|max:999']);
        $cart = [];
        foreach ($data['items'] as $line) {
            [$product,$variant] = explode(':', $line['product']);
            $cart[] = [
                'product_id' => (int) $product,
                'variant_id' => (int) $variant ?: null,
                'unit_price' => $line['unit_price'],
                'quantity' => (int) $line['quantity']];
        }
        unset($data['items']);
        $data['address_line1'] ??= 'Nursery Pickup';
        $details = [...$data,
            'payment_method' => 'manual',
            'city' => '',
            'state' => '',
            'postal_code' => ''];
        $order = DB::transaction(function () use ($creator, $details, $cart, $enquiry): Order {
            if (! $enquiry) {
                return $creator->create($details, $cart);
            }
            $locked = CartEnquiry::lockForUpdate()->findOrFail($enquiry->id);
            if (! $locked->canConvert()) {
                throw ValidationException::withMessages(['enquiry' => 'This enquiry is cancelled or already converted.']);
            }
            $order = $creator->create($details, $cart);
            $locked->update(['order_id' => $order->id, 'status' => 'confirmed']);
            $order->recordEvent('Converted from WhatsApp enquiry '.$locked->reference);

            return $order;
        }, 3);

        return to_route('admin.orders.show', $order);
    }
}
