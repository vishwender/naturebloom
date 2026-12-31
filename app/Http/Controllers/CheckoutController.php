<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\CartAvailability;
use App\Support\CreateOrder;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cart = session('cart', []);
        if (config('services.quote_only') || collect($cart)->containsStrict('price', null)) {
            return to_route('cart.index')->withErrors(['cart' => 'Send your cart on WhatsApp to confirm prices first.']);
        }
        if (! $cart) {
            return to_route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }
        $subtotal = collect($cart)->sum(fn (array $line): float => $line['price'] * $line['quantity']);
        $submission = $request->session()->remember('checkout_id', fn (): string => (string) Str::uuid());

        return view('checkout.index', compact('cart', 'subtotal', 'submission'));
    }

    public function store(Request $request, CreateOrder $creator): RedirectResponse
    {
        $cart = session('cart', []);
        if (config('services.quote_only') || collect($cart)->containsStrict('price', null)) {
            return to_route('cart.index')->withErrors(['cart' => 'Send your cart on WhatsApp to confirm prices first.']);
        }
        if (! $cart) {
            return to_route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }
        if ($unavailable = CartAvailability::unavailable($cart)) {
            return to_route('cart.index')->withErrors(['cart' => CartAvailability::message($unavailable)]);
        }
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone' => ['required', 'string', 'regex:/^(?:\+?91[ -]?)?[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:255',
            'delivery_method' => 'required_if:payment_method,whatsapp|in:delivery,pickup',
            'delivery_zone' => ['exclude_if:delivery_method,pickup', 'required', 'string', Rule::in(array_keys(config('services.delivery_zones')))],
            'address_line1' => 'required_unless:delivery_method,pickup|string|max:500',
            'address_line2' => 'nullable|string|max:500',
            'city' => 'required_unless:delivery_method,pickup|string|max:150',
            'state' => 'required_unless:delivery_method,pickup|string|max:150',
            'postal_code' => 'required_unless:delivery_method,pickup|digits:6',
            'customer_note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:whatsapp,cod',
            'submission_id' => 'required_if:payment_method,whatsapp|uuid',
        ]);
        if (($data['submission_id'] ?? null) !== session('checkout_id')) {
            return back()->withErrors(['cart' => 'Checkout expired. Please reload your cart.']);
        }
        $data['delivery_method'] ??= 'delivery';
        $data['delivery_charge'] = $data['delivery_method'] === 'pickup'
            ? 0
            : config('services.delivery_zones')[$data['delivery_zone']]['charge'];
        unset($data['delivery_zone']);
        if ($data['delivery_method'] === 'pickup') {
            $data['address_line1'] = 'Nursery Pickup';
            $data['address_line2'] = null;
            $data['city'] = $data['state'] = $data['postal_code'] = '';
        }
        $order = $creator->create([...$data,
            'user_id' => auth()->id(),
            'source' => 'website'], $cart);
        session()->forget('checkout_id');
        if ($order->payment_method === 'razorpay') {
            return to_route('razorpay.pay', $order->public_token);
        }
        session()->forget('cart');
        if ($order->payment_method === 'whatsapp') {
            session()->flash('last_whatsapp_order', $order->public_token);

            return redirect()->away(WhatsApp::order($order->load('items')))->withHeaders(['Cache-Control' => 'no-store, private', 'Referrer-Policy' => 'no-referrer']);
        }

        return to_route('checkout.success', $order->public_token);
    }

    public function success(string $token): View
    {
        $order = Order::where('public_token', $token)->with('items')->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
