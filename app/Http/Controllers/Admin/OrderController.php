<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Orders List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $orders = Order::query()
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
                fn($query) =>
                $query->where(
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

    public function show(Order $order)
    {
        $order->load([
            'items.product',
            'items.variant',
        ]);


        return view(
            'admin.orders.show',
            compact('order')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Order Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        Order $order
    ) {
        $data = $request->validate([
            'status' => [
                'required',
                'in:payment_pending,pending,confirmed,processing,out_for_delivery,delivered,cancelled',
            ],
        ]);


        $oldStatus = $order->status;
        $newStatus = $data['status'];


        /*
        |--------------------------------------------------------------------------
        | Nothing changed
        |--------------------------------------------------------------------------
        */

        if ($oldStatus === $newStatus) {

            return back()->with(
                'success',
                'Order status is already up to date.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Load items once
        |--------------------------------------------------------------------------
        */

        $order->load([
            'items.product',
            'items.variant',
        ]);


        DB::transaction(
            function () use (
                $order,
                $oldStatus,
                $newStatus
            ) {

                /*
                |--------------------------------------------------------------------------
                | Restore stock when cancelling
                |--------------------------------------------------------------------------
                */

                if (
                    $newStatus === 'cancelled'
                    && $oldStatus !== 'cancelled'
                ) {

                    foreach ($order->items as $item) {

                        /*
                        |--------------------------------------------------------------------------
                        | Variant stock
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $item->product_variant_id
                            && $item->variant
                        ) {

                            $item->variant->increment(
                                'stock_quantity',
                                $item->quantity
                            );

                            continue;
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Base product stock
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $item->product
                            && $item->product->manage_stock
                        ) {

                            $item->product->increment(
                                'stock_quantity',
                                $item->quantity
                            );
                        }
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Re-deduct stock when reopening cancelled order
                |--------------------------------------------------------------------------
                */

                if (
                    $oldStatus === 'cancelled'
                    && $newStatus !== 'cancelled'
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Check all stock BEFORE changing anything
                    |--------------------------------------------------------------------------
                    */

                    foreach ($order->items as $item) {

                        if (
                            $item->product_variant_id
                            && $item->variant
                        ) {

                            if (
                                $item->variant->stock_quantity
                                < $item->quantity
                            ) {

                                throw ValidationException::withMessages([
                                    'status' =>
                                    "Not enough stock for {$item->product_name} ({$item->variant_name}).",
                                ]);
                            }

                            continue;
                        }


                        if (
                            $item->product
                            && $item->product->manage_stock
                            && $item->product->stock_quantity
                            < $item->quantity
                        ) {

                            throw ValidationException::withMessages([
                                'status' =>
                                "Not enough stock for {$item->product_name}.",
                            ]);
                        }
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Stock is available — now deduct
                    |--------------------------------------------------------------------------
                    */

                    foreach ($order->items as $item) {

                        if (
                            $item->product_variant_id
                            && $item->variant
                        ) {

                            $item->variant->decrement(
                                'stock_quantity',
                                $item->quantity
                            );

                            continue;
                        }


                        if (
                            $item->product
                            && $item->product->manage_stock
                        ) {

                            $item->product->decrement(
                                'stock_quantity',
                                $item->quantity
                            );
                        }
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Update order
                |--------------------------------------------------------------------------
                */

                $order->update([
                    'status' => $newStatus,
                ]);
            }
        );


        return back()->with(
            'success',
            'Order status updated successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Payment Status
    |--------------------------------------------------------------------------
    */

    public function updatePaymentStatus(
        Request $request,
        Order $order
    ) {
        $data = $request->validate([
            'payment_status' => [
                'required',
                'in:pending,paid,failed,refunded',
            ],
        ]);


        if (
            $order->payment_status
            === $data['payment_status']
        ) {

            return back()->with(
                'success',
                'Payment status is already up to date.'
            );
        }


        $order->update([
            'payment_status' =>
            $data['payment_status'],
        ]);


        return back()->with(
            'success',
            'Payment status updated successfully.'
        );
    }
}
