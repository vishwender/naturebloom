<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        abort_unless(
            $product->status,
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
            ->where('status', true)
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

    public function sortImages(
        Request $request,
        Product $product
    ) {

        $data = $request->validate([
            'images' => [
                'required',
                'array',
            ],

            'images.*' => [
                'required',
                'integer',
            ],
        ]);

        $productImageIds = $product
            ->images()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($data['images'] as $imageId) {

            abort_unless(
                in_array(
                    (int) $imageId,
                    $productImageIds,
                    true
                ),
                403
            );
        }

        DB::transaction(function () use (
            $data,
            $product
        ) {

            foreach (
                $data['images'] as $index => $imageId
            ) {

                $product
                    ->images()
                    ->whereKey($imageId)
                    ->update([
                        'sort_order' => $index + 1,
                    ]);
            }
        });

        return response()->json([
            'success' => true,
        ]);
    }
}
