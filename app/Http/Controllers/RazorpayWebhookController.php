<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature =
            $request->header(
                'X-Razorpay-Signature'
            );


        if (! $signature) {

            return response()->json([
                'message' => 'Missing signature.',
            ], 400);
        }


        /*
        |--------------------------------------------------------------------------
        | IMPORTANT:
        | Use RAW request body for webhook verification.
        |--------------------------------------------------------------------------
        */

        $payload =
            $request->getContent();


        $expectedSignature =
            hash_hmac(
                'sha256',
                $payload,
                config(
                    'services.razorpay.webhook_secret'
                )
            );


        if (
            ! hash_equals(
                $expectedSignature,
                $signature
            )
        ) {

            Log::warning(
                'Invalid Razorpay webhook signature.'
            );


            return response()->json([
                'message' => 'Invalid signature.',
            ], 400);
        }


        $event =
            $request->input('event');


        match ($event) {

            'order.paid' =>
            $this->handleOrderPaid(
                $request
            ),

            'payment.failed' =>
            $this->handlePaymentFailed(
                $request
            ),

            default => null,
        };


        return response()->json([
            'success' => true,
        ]);
    }


    private function handleOrderPaid(
        Request $request
    ): void {

        $razorpayOrderId =
            $request->input(
                'payload.order.entity.id'
            );


        $paymentId =
            $request->input(
                'payload.payment.entity.id'
            );


        if (! $razorpayOrderId) {
            return;
        }


        $order =
            Order::query()
            ->where(
                'razorpay_order_id',
                $razorpayOrderId
            )
            ->first();


        if (! $order) {

            Log::warning(
                'Razorpay webhook order not found.',
                [
                    'razorpay_order_id' =>
                    $razorpayOrderId,
                ]
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Idempotent:
        | If already paid, do nothing.
        |--------------------------------------------------------------------------
        */

        if (
            $order->payment_status
            === 'paid'
        ) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | If stock was already restored because the order expired,
        | do NOT silently mark it paid.
        |--------------------------------------------------------------------------
        */

        if ($order->stock_restored_at) {

            Log::critical(
                'Payment received after stock restoration.',
                [
                    'order_id' =>
                    $order->id,

                    'razorpay_order_id' =>
                    $razorpayOrderId,

                    'razorpay_payment_id' =>
                    $paymentId,
                ]
            );

            return;
        }


        $order->update([
            'razorpay_payment_id' =>
            $paymentId,

            'payment_status' =>
            'paid',

            'payment_expires_at' =>
            null,

            'status' =>
            'pending',
        ]);
    }


    private function handlePaymentFailed(
        Request $request
    ): void {

        $razorpayOrderId =
            $request->input(
                'payload.payment.entity.order_id'
            );


        $paymentId =
            $request->input(
                'payload.payment.entity.id'
            );


        if (! $razorpayOrderId) {
            return;
        }


        $order =
            Order::query()
            ->where(
                'razorpay_order_id',
                $razorpayOrderId
            )
            ->first();


        if (! $order) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Do NOT restore stock here.
        |
        | A failed attempt may be followed by another payment attempt.
        | Stock remains reserved until the order expires.
        |--------------------------------------------------------------------------
        */

        if (
            $order->payment_status
            !== 'paid'
        ) {

            $order->update([
                'payment_status' =>
                'failed',

                'razorpay_payment_id' =>
                $paymentId
                    ?: $order
                    ->razorpay_payment_id,
            ]);
        }
    }
}
