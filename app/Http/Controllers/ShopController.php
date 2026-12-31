<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function categories(): View
    {
        $catalogue = Category::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return view('shop.categories', [
            'catalogue' => $catalogue,
            'tiles' => $catalogue->whereNull('parent_id'),
            'parentCategory' => null,
        ]);
    }

    public function category(Request $request, Category $category): View|RedirectResponse
    {
        if (! $category->status && $category->parent?->status && in_array($category->slug, [
            'seasonal-flowers', 'seasonal-plants', 'seasonal', 'landscaping', 'landscaping-plants',
            'indoor-ornamental-plants', 'outdoor-landscaping-plants', 'succulents-cactus',
        ], true)) {
            return to_route('shop.category', $category->parent->slug, 301);
        }

        abort_unless($category->status, 404);

        $children = $category->children()->where('status', true)->orderBy('name')->orderBy('id')->get();

        if ($children->isNotEmpty()) {
            return view('shop.categories', [
                'tiles' => $children,
                'parentCategory' => $category,
            ]);
        }

        return $this->index($request, $category);
    }

    public function index(Request $request, ?Category $category = null): View
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:150',
            'category' => 'nullable|string|max:255',
            'min' => 'nullable|numeric|min:0',
            'max' => 'nullable|numeric|min:0',
            'available' => 'nullable|boolean',
            'sort' => 'nullable|in:price_low,price_high,name,newest']);
        $categories = Category::with('parent.parent')->where('status', true)->orderBy('sort_order')->get();
        if (config('services.quote_only')) {
            unset($filters['min'], $filters['max']);
            if (in_array($filters['sort'] ?? null, ['price_low', 'price_high'], true)) {
                unset($filters['sort']);
            }
        }
        if ($request->filled('category')) {
            $category = $categories->firstWhere('slug', $filters['category']);
            abort_unless($category, 404);
        }
        $active = fn ($query) => $query->where('status', true);
        $products = Product::where('status', true)->with(['images', 'primaryImage',
            'variants' => $active]);
        if ($category) {
            $children = $categories->where('parent_id', $category->id)->pluck('id');
            $grandchildren = $categories->whereIn('parent_id', $children)->pluck('id');
            $products->whereIn('category_id', [$category->id, ...$children, ...$grandchildren]);
        }
        if ($request->filled('q')) {
            $term = '%'.trim($filters['q']).'%';
            $products->where(fn ($query) => $query->where('name', 'like', $term)->orWhere('short_description', 'like', $term)->orWhere('description', 'like', $term));
        }
        foreach ([
            'min' => '>=',
            'max' => '<='] as $key => $operator) {
            if (isset($filters[$key])) {
                $products->whereRaw("coalesce(sale_price,price) $operator cast(? as decimal(12,2))", [$filters[$key]]);
            }
        }
        if (! config('services.quote_only') && $request->boolean('available')) {
            $products->where(fn ($query) => $query->whereHas('variants', fn ($variants) => $active($variants)->where('stock_quantity', '>', 0))
                ->orWhere(fn ($base) => $base->whereDoesntHave('variants', $active)->where(fn ($stock) => $stock->where('manage_stock', false)->orWhere('stock_quantity', '>', 0))));
        }
        match ($filters['sort'] ?? 'newest') {
            'price_low' => $products->orderByRaw('coalesce(sale_price,price) asc'),
            'price_high' => $products->orderByRaw('coalesce(sale_price,price) desc'),
            'name' => $products->orderBy('name'),
            default => $products->latest(),
        };
        $products = $products->orderBy('id')->paginate(20)->withQueryString();

        return view($category ? 'shop.category' : 'shop.index', compact('category', 'categories', 'products'));
    }
}
