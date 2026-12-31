<?php

namespace App\Support;

use App\Models\Product;

class CartAvailability
{
    /**
     * Names of cart items that can no longer be bought.
     *
     * @param  array<array{product_id:int,variant_id:?int,name:string,variant_name:?string}>  $cart
     * @return list<string>
     */
    public static function unavailable(array $cart): array
    {
        $products = Product::visible()
            ->with(['variants' => fn ($query) => $query->where('status', true)])
            ->findMany(array_column($cart, 'product_id'))
            ->keyBy('id');

        return collect($cart)
            ->reject(function (array $item) use ($products): bool {
                $product = $products->get($item['product_id']);

                return $product && (empty($item['variant_id']) || $product->variants->contains('id', $item['variant_id']));
            })
            ->map(fn (array $item): string => $item['name'].(empty($item['variant_name']) ? '' : ' ('.$item['variant_name'].')'))
            ->values()->all();
    }

    /** @param  list<string>  $names */
    public static function message(array $names): string
    {
        return 'No longer available: '.implode(', ', $names).'. Remove from your cart to continue.';
    }
}
