<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireUnpaidOrders extends Command
{
    protected $signature =
    'orders:expire-unpaid';

    protected $description =
    'Cancel expired unpaid Razorpay orders and restore their stock';


    public function handle(): int
    {
        $orders = Order::query()
            ->where(
                'payment_method',
                'razorpay'
            )
            ->whereIn(
                'payment_status',
                [
                    'pending',
                    'failed',
                ]
            )
            ->where(
                'status',
                'payment_pending'
            )
            ->whereNull(
                'stock_restored_at'
            )
            ->whereNotNull(
                'payment_expires_at'
            )
            ->where(
                'payment_expires_at',
                '<=',
                now()
            )
            ->with([
                'items.product',
                'items.variant',
            ])
            ->get();


        foreach ($orders as $order) {

            DB::transaction(
                function () use ($order) {

                    /*
                    |--------------------------------------------------------------------------
                    | Lock order so it cannot be processed twice
                    |--------------------------------------------------------------------------
                    */

                    $lockedOrder =
                        Order::query()
                        ->lockForUpdate()
                        ->find(
                            $order->id
                        );


                    if (
                        ! $lockedOrder
                        || $lockedOrder
                        ->payment_status
                        === 'paid'
                        || $lockedOrder
                        ->stock_restored_at
                    ) {
                        return;
                    }


                    $lockedOrder->load([
                        'items.product',
                        'items.variant',
                    ]);


                    foreach (
                        $lockedOrder->items
                        as $item
                    ) {

                        /*
                        |--------------------------------------------------------------------------
                        | Restore variant stock
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $item
                            ->product_variant_id
                            && $item->variant
                        ) {

                            $item->variant
                                ->increment(
                                    'stock_quantity',
                                    $item->quantity
                                );

                            continue;
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Restore normal product stock
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $item->product
                            && $item->product
                            ->manage_stock
                        ) {

                            $item->product
                                ->increment(
                                    'stock_quantity',
                                    $item->quantity
                                );
                        }
                    }


                    $lockedOrder->update([
                        'status' =>
                        'cancelled',

                        'payment_status' =>
                        'failed',

                        'stock_restored_at' =>
                        now(),
                    ]);
                }
            );


            $this->info(
                "Expired {$order->order_number}"
            );
        }


        $this->info(
            "{$orders->count()} order(s) expired."
        );


        return self::SUCCESS;
    }
}
