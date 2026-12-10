<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'Your cart is empty.',
                ]);
        }

        $subtotal = collect($cart)->sum(
            fn ($item) => (float) $item['price']
                * (int) $item['quantity']
        );

        $deliveryCharge = $subtotal >= 999
            ? 0
            : 100;

        $total = $subtotal + $deliveryCharge;

        return view(
            'checkout.index',
            compact(
                'cart',
                'subtotal',
                'deliveryCharge',
                'total'
            )
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'address_line1' => [
                'required',
                'string',
                'max:500',
            ],

            'address_line2' => [
                'nullable',
                'string',
                'max:500',
            ],

            'city' => [
                'required',
                'string',
                'max:150',
            ],

            'state' => [
                'required',
                'string',
                'max:150',
            ],

            'postal_code' => [
                'required',
                'string',
                'max:20',
            ],

            'customer_note' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'payment_method' => [
                'required',
                'in:cod,razorpay',
            ],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'Your cart is empty.',
                ]);
        }

        $order = DB::transaction(
            function () use ($cart, $data) {

                $validatedItems = [];
                $subtotal = 0;

                /*
                |--------------------------------------------------------------------------
                | Validate every cart item against current DB data
                |--------------------------------------------------------------------------
                */

                foreach ($cart as $item) {

                    $product = Product::query()
                        ->where('status', true)
                        ->lockForUpdate()
                        ->findOrFail(
                            $item['product_id']
                        );

                    $variant = null;

                    if (! empty($item['variant_id'])) {

                        $variant = ProductVariant::query()
                            ->where(
                                'product_id',
                                $product->id
                            )
                            ->where('status', true)
                            ->lockForUpdate()
                            ->findOrFail(
                                $item['variant_id']
                            );
                    }

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1) {
                        throw ValidationException::withMessages([
                            'cart' => 'Invalid cart quantity.',
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Stock validation
                    |--------------------------------------------------------------------------
                    */

                    if ($variant) {

                        if (
                            $variant->stock_quantity
                            < $quantity
                        ) {

                            throw ValidationException::withMessages([
                                'cart' => "{$product->name} ({$variant->name}) does not have enough stock.",
                            ]);
                        }
                    } elseif (
                        $product->manage_stock
                        && $product->stock_quantity
                        < $quantity
                    ) {

                        throw ValidationException::withMessages([
                            'cart' => "{$product->name} does not have enough stock.",
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Get current price from database
                    |--------------------------------------------------------------------------
                    */

                    $price =
                        $variant?->sale_price
                        ?? $variant?->price
                        ?? $product->sale_price
                        ?? $product->price;

                    $price = (float) $price;

                    $lineTotal =
                        $price * $quantity;

                    $subtotal += $lineTotal;

                    $validatedItems[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'quantity' => $quantity,
                        'price' => $price,
                        'total' => $lineTotal,
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | Delivery
                |--------------------------------------------------------------------------
                */

                $deliveryCharge =
                    $subtotal >= 999
                    ? 0
                    : 100;

                $discount = 0;

                $total =
                    $subtotal
                    + $deliveryCharge
                    - $discount;

                /*
                |--------------------------------------------------------------------------
                | Create order
                |--------------------------------------------------------------------------
                */

                $order = Order::create([
                    'user_id' => auth()->id(),

                    'order_number' => $this->generateOrderNumber(),

                    'public_token' => (string) Str::uuid(),

                    'customer_name' => $data['customer_name'],

                    'email' => $data['email'] ?? null,

                    'phone' => $data['phone'],

                    'address_line1' => $data['address_line1'],

                    'address_line2' => $data['address_line2']
                        ?? null,

                    'city' => $data['city'],

                    'state' => $data['state'],

                    'postal_code' => $data['postal_code'],

                    'customer_note' => $data['customer_note']
                        ?? null,

                    'subtotal' => $subtotal,

                    'delivery_charge' => $deliveryCharge,

                    'discount' => $discount,

                    'total' => $total,

                    'payment_method' => $data['payment_method'],

                    'payment_status' => 'pending',

                    'payment_expires_at' => $data['payment_method'] === 'razorpay'
                        ? now()->addMinutes(30)
                        : null,

                    'status' => $data['payment_method'] === 'razorpay'
                        ? 'payment_pending'
                        : 'pending',

                ]);

                /*
                |--------------------------------------------------------------------------
                | Create order items and deduct stock
                |--------------------------------------------------------------------------
                */

                foreach ($validatedItems as $item) {

                    $product =
                        $item['product'];

                    $variant =
                        $item['variant'];

                    $order->items()->create([
                        'product_id' => $product->id,

                        'product_variant_id' => $variant?->id,

                        'product_name' => $product->name,

                        'variant_name' => $variant?->name,

                        'price' => $item['price'],

                        'quantity' => $item['quantity'],

                        'total' => $item['total'],
                    ]);

                    if ($variant) {

                        $variant->decrement(
                            'stock_quantity',
                            $item['quantity']
                        );
                    } elseif ($product->manage_stock) {

                        $product->decrement(
                            'stock_quantity',
                            $item['quantity']
                        );
                    }
                }

                return $order;
            }
        );

        if ($order->payment_method === 'razorpay') {

            return redirect()->route(
                'razorpay.pay',
                [
                    'token' => $order->public_token,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | COD order complete
        |--------------------------------------------------------------------------
        */

        session()->forget('cart');

        return redirect()->route(
            'checkout.success',
            [
                'token' => $order->public_token,
            ]
        );
    }

    public function success(string $token)
    {
        $order = Order::query()
            ->where(
                'public_token',
                $token
            )
            ->with('items')
            ->firstOrFail();

        return view(
            'checkout.success',
            compact('order')
        );
    }

    private function generateOrderNumber(): string
    {
        do {

            $number =
                'NB-'
                .now()->format('Ymd')
                .'-'
                .strtoupper(
                    Str::random(6)
                );
        } while (
            Order::where(
                'order_number',
                $number
            )->exists()
        );

        return $number;
    }
}
