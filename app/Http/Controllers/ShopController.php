<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with([
                'category',
                'primaryImage',
            ])
            ->where('status', true)

            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('q'),
                function ($query) use ($request) {

                    $search = trim($request->q);

                    $query->where(function ($query) use ($search) {

                        $query
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('short_description', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }
            )

            /*
            |--------------------------------------------------------------------------
            | Category Filter
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->filled('category'),
                function ($query) use ($request) {

                    $query->whereHas(
                        'category',
                        fn($query) =>
                        $query->where('slug', $request->category)
                    );
                }
            )

            /*
            |--------------------------------------------------------------------------
            | Sorting
            |--------------------------------------------------------------------------
            */

            ->when(
                $request->sort === 'price_low',
                fn($query) => $query->orderBy('price')
            )

            ->when(
                $request->sort === 'price_high',
                fn($query) => $query->orderByDesc('price')
            )

            ->when(
                $request->sort === 'name',
                fn($query) => $query->orderBy('name')
            )

            ->when(
                ! $request->filled('sort'),
                fn($query) => $query->latest()
            )

            ->paginate(12)
            ->withQueryString();

        return view(
            'shop.index',
            compact(
                'categories',
                'products'
            )
        );
    }


    public function category(
        Category $category,
        Request $request
    ) {

        abort_unless(
            $category->status,
            404
        );

        $products = $category
            ->products()
            ->with([
                'category',
                'primaryImage',
            ])
            ->where('status', true)

            ->when(
                $request->sort === 'price_low',
                fn($query) =>
                $query->orderBy('price')
            )

            ->when(
                $request->sort === 'price_high',
                fn($query) =>
                $query->orderByDesc('price')
            )

            ->when(
                $request->sort === 'name',
                fn($query) =>
                $query->orderBy('name')
            )

            ->when(
                ! $request->filled('sort'),
                fn($query) =>
                $query->latest()
            )

            ->paginate(12)
            ->withQueryString();


        return view(
            'shop.category',
            compact(
                'category',
                'products'
            )
        );
    }
}
