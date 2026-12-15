<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\WhatsApp;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (config('services.quote_only')) {
            foreach ($cart as $key => $item) {
                $cart[$key]['price'] = null;
            }
        }
        $subtotal = collect($cart)->containsStrict('price', null)
            ? null
            : collect($cart)->sum(fn (array $item): float => $item['price'] * $item['quantity']);
        $whatsappUrl = WhatsApp::cart($cart);

        return view('cart.index', compact('cart', 'subtotal', 'whatsappUrl'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
            ],

            'variant_id' => [
                'nullable',
                'exists:product_variants,id',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:99',
            ],
        ]);

        $product = Product::query()
            ->with([
                'primaryImage',
                'variants',
            ])
            ->where('status', true)
            ->findOrFail(
                $data['product_id']
            );

        if (empty($data['variant_id']) && $product->variants->where('status', true)->isNotEmpty()) {
            return back()->withErrors(['cart' => 'Choose a product option first.']);
        }
        $variant = null;

        if (! empty($data['variant_id'])) {

            $variant = ProductVariant::query()
                ->where(
                    'product_id',
                    $product->id
                )
                ->where('status', true)
                ->findOrFail(
                    $data['variant_id']
                );
        }

        $quantity = (int) $data['quantity'];

        $cart = session('cart', []);
        $cartKey = $product->id.':'.($variant?->id ?? 0);
        $quantity += $cart[$cartKey]['quantity'] ?? 0;

        if ($quantity > 99) {
            return back()->withErrors(['cart' => 'You can request up to 99 of each item.']);
        }

        $stock = $variant ?? ($product->manage_stock ? $product : null);
        if (! $product->enquiry_only && $stock && $stock->stock_quantity < $quantity) {
            return back()->withErrors(['cart' => 'Requested quantity is not available.']);
        }

        $price = $variant?->sale_price ?? $variant?->price ?? $product->sale_price ?? $product->price;
        $cart[$cartKey] = [
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
            'name' => $product->name,
            'variant_name' => $variant?->name,
            'slug' => $product->slug,
            'price' => $product->price_on_request ? null : (float) $price,
            'quantity' => $quantity,
            'image' => $product->primaryImage?->image,
        ];

        session()->put(
            'cart',
            $cart
        );

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Product added to your cart.'
            );
    }

    public function update(
        Request $request,
        string $key
    ) {

        $data = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:99',
            ],
        ]);

        $cart = session()->get(
            'cart',
            []
        );

        abort_unless(
            isset($cart[$key]),
            404
        );

        $item = $cart[$key];

        $product = Product::with('variants')->where('status', true)->findOrFail(
            $item['product_id']
        );

        if ($item['variant_id']) {

            $variant =
                ProductVariant::query()
                    ->where(
                        'product_id',
                        $product->id
                    )
                    ->where('status', true)->findOrFail(
                        $item['variant_id']
                    );

            if (
                $variant->stock_quantity <
                $data['quantity']
            ) {

                return back()->withErrors([
                    'cart' => 'Requested quantity exceeds available stock.',
                ]);
            }
        } elseif (
            ! $product->enquiry_only && $product->manage_stock
            && $product->stock_quantity <
            $data['quantity']
        ) {

            return back()->withErrors([
                'cart' => 'Requested quantity exceeds available stock.',
            ]);
        }

        $cart[$key]['quantity'] =
            (int) $data['quantity'];

        session()->put(
            'cart',
            $cart
        );

        return back()->with(
            'success',
            'Cart updated.'
        );
    }

    public function destroy(string $key)
    {
        $cart = session()->get(
            'cart',
            []
        );

        if (isset($cart[$key])) {

            unset(
                $cart[$key]
            );

            session()->put(
                'cart',
                $cart
            );
        }

        return back()->with(
            'success',
            'Product removed from cart.'
        );
    }
}
