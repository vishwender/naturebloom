<?php

namespace App\Http\Controllers;

use App\Models\CartEnquiry;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\CartAvailability;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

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

        return view('cart.index', compact('cart', 'subtotal'));
    }

    public function enquire(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'submission_id' => 'required|uuid',
            'customer_name' => ['nullable', 'string', 'max:150', 'not_regex:/[\r\n]/'],
            'phone' => ['nullable', 'digits:10'],
        ]);
        $items = collect($request->session()->get('cart', []))
            ->map(fn (array $item): array => Arr::only($item, ['product_id', 'variant_id', 'name', 'variant_name', 'quantity']))
            ->values()->all();
        if (! $items) {
            return to_route('cart.index')->withErrors(['cart' => 'Add products before requesting a quote.']);
        }

        if ($unavailable = CartAvailability::unavailable($items)) {
            return to_route('cart.index')->withErrors(['cart' => CartAvailability::message($unavailable)]);
        }

        $key = json_encode([$data, $items], JSON_THROW_ON_ERROR);
        $enquiry = CartEnquiry::firstOrCreate([
            'reference' => 'WA-'.strtoupper(substr(hash_hmac('sha256', $key, config('app.key')), 0, 16)),
        ], [
            'customer_name' => $data['customer_name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'items' => $items,
        ]);

        return redirect()->away(WhatsApp::cart($enquiry))
            ->withHeaders(['Cache-Control' => 'no-store, private', 'Referrer-Policy' => 'no-referrer']);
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
            ->visible()
            ->findOrFail(
                $data['product_id']
            );

        if (! config('services.quote_only') && empty($data['variant_id']) && $product->variants->where('status', true)->isNotEmpty()) {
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
        if (! $product->price_on_request && $stock && $stock->stock_quantity < $quantity) {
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
            'image' => ($variant ? $product->images()->where('product_variant_id', $variant->id)->value('image') : null)
                ?? $product->primaryImage?->image,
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

        if ($unavailable = CartAvailability::unavailable([$item])) {
            return back()->withErrors(['cart' => CartAvailability::message($unavailable)]);
        }

        $product = Product::with('variants')->visible()->findOrFail(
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
                ! $product->price_on_request && $variant->stock_quantity <
                $data['quantity']
            ) {

                return back()->withErrors([
                    'cart' => 'Requested quantity exceeds available stock.',
                ]);
            }
        } elseif (
            ! $product->price_on_request && $product->manage_stock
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
