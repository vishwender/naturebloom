<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('status', true)
            ->where('featured', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $bestSellers = Product::query()
            ->with(['category', 'primaryImage'])
            ->where('status', true)
            ->where('best_seller', true)
            ->latest()
            ->limit(4)
            ->get();

        $newArrivals = Product::query()
            ->with(['category', 'primaryImage'])
            ->where('status', true)
            ->where('new_arrival', true)
            ->latest()
            ->limit(4)
            ->get();

        return view('home.index', compact(
            'categories',
            'bestSellers',
            'newArrivals'
        ));
    }
}
