<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RazorpayController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Razorpay payment page
    |--------------------------------------------------------------------------
    */

    public function pay(string $token)
    {
        $order = Order::query()
            ->where('public_token', $token)
            ->with('items')
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Already paid
        |--------------------------------------------------------------------------
        */

        if ($order->payment_status === 'paid') {

            return redirect()->route(
                'checkout.success',
                [
                    'token' => $order->public_token,
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Only Razorpay orders belong here
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $order->payment_method === 'razorpay',
            404
        );


        /*
        |--------------------------------------------------------------------------
        | Create Razorpay order only once
        |--------------------------------------------------------------------------
        */

        if (! $order->razorpay_order_id) {

            $response = Http::withBasicAuth(
                config('services.razorpay.key_id'),
                config('services.razorpay.key_secret')
            )
                ->acceptJson()
                ->post(
                    'https://api.razorpay.com/v1/orders',
                    [
                        /*
                        | Razorpay amount is in paise.
                        */
                        'amount' =>
                        (int) round(
                            ((float) $order->total) * 100
                        ),

                        'currency' => 'INR',

                        'receipt' =>
                        $order->order_number,

                        'notes' => [
                            'nature_bloom_order_id' =>
                            (string) $order->id,

                            'order_number' =>
                            $order->order_number,
                        ],
                    ]
                );


            if ($response->failed()) {

                Log::error(
                    'Razorpay order creation failed',
                    [
                        'order_id' => $order->id,
                        'response' => $response->body(),
                    ]
                );


                return redirect()
                    ->route('checkout.index')
                    ->withErrors([
                        'payment' =>
                        'Unable to start online payment. Please try again.',
                    ]);
            }


            $razorpayOrder =
                $response->json();


            if (
                empty($razorpayOrder['id'])
            ) {

                return redirect()
                    ->route('checkout.index')
                    ->withErrors([
                        'payment' =>
                        'Invalid response from payment gateway.',
                    ]);
            }


            $order->update([
                'razorpay_order_id' =>
                $razorpayOrder['id'],
            ]);
        }


        return view(
            'checkout.razorpay',
            [
                'order' => $order,

                'razorpayKey' =>
                config(
                    'services.razorpay.key_id'
                ),
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Verify successful payment
    |--------------------------------------------------------------------------
    */

    public function verify(
        Request $request,
        string $token
    ) {
        $data = $request->validate([
            'razorpay_payment_id' => [
                'required',
                'string',
            ],

            'razorpay_order_id' => [
                'required',
                'string',
            ],

            'razorpay_signature' => [
                'required',
                'string',
            ],
        ]);


        $order = Order::query()
            ->where(
                'public_token',
                $token
            )
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Prevent verifying against another Razorpay order
        |--------------------------------------------------------------------------
        */

        if (
            ! $order->razorpay_order_id
            || ! hash_equals(
                $order->razorpay_order_id,
                $data['razorpay_order_id']
            )
        ) {

            return response()->json([
                'success' => false,
                'message' =>
                'Invalid Razorpay order.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Signature verification
        |--------------------------------------------------------------------------
        |
        | Razorpay calculates:
        |
        | HMAC-SHA256(
        |     razorpay_order_id|razorpay_payment_id,
        |     key_secret
        | )
        |
        |--------------------------------------------------------------------------
        */

        $payload =
            $order->razorpay_order_id
            . '|'
            . $data['razorpay_payment_id'];


        $expectedSignature =
            hash_hmac(
                'sha256',
                $payload,
                config(
                    'services.razorpay.key_secret'
                )
            );


        if (
            ! hash_equals(
                $expectedSignature,
                $data['razorpay_signature']
            )
        ) {

            Log::warning(
                'Razorpay signature verification failed',
                [
                    'order_id' =>
                    $order->id,

                    'razorpay_order_id' =>
                    $data['razorpay_order_id'],

                    'payment_id' =>
                    $data['razorpay_payment_id'],
                ]
            );


            return response()->json([
                'success' => false,
                'message' =>
                'Payment verification failed.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Payment verified
        |--------------------------------------------------------------------------
        */

        $order->update([
            'razorpay_payment_id' =>
            $data['razorpay_payment_id'],

            'payment_status' =>
            'paid',

            'status' =>
            'pending',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Order is complete — clear cart
        |--------------------------------------------------------------------------
        */

        session()->forget('cart');


        return response()->json([
            'success' => true,

            'redirect' =>
            route(
                'checkout.success',
                [
                    'token' =>
                    $order->public_token,
                ]
            ),
        ]);
    }
}
