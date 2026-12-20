<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function sitemap(): Response
    {
        $categories = Category::where('status', true)->select('slug')->cursor();
        $products = Product::where('status', true)->select('slug')->cursor();

        return response()->view('sitemap', compact('categories', 'products'))->header('Content-Type', 'application/xml');
    }

    public function index(): View
    {
        $catalogue = Category::query()
            ->where('status', true)
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();
        $categories = $catalogue->where('featured', true);

        $bestSellers = Product::query()
            ->with(['primaryImage', 'images', 'variants' => fn ($query) => $query->where('status', true)])
            ->where('status', true)
            ->where('best_seller', true)
            ->latest()
            ->limit(5)
            ->get();

        return view('home.index', compact('catalogue', 'categories', 'bestSellers'));
    }
}
