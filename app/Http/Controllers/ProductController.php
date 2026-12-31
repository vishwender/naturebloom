<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        abort_unless(
            $product->status && $product->category?->status,
            404
        );

        $product->load([
            'category',
            'images', 'primaryImage',
            'variants' => function ($query) {
                $query
                    ->where('status', true)
                    ->orderBy('id');
            },
        ]);

        $relatedProducts = Product::query()
            ->with([
                'category',
                'primaryImage', 'images', 'variants' => fn ($query) => $query->where('status', true),
            ])
            ->visible()
            ->where(
                'category_id',
                $product->category_id
            )
            ->where(
                'id',
                '!=',
                $product->id
            )
            ->latest()
            ->limit(4)
            ->get();

        return view(
            'products.show',
            compact(
                'product',
                'relatedProducts'
            )
        );
    }
}
