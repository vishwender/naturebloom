@extends('layouts.store')
@section('title',($category?->name ?? 'Shop Plants').' | Nature Bloom')
@section('description',$category?->description ?: 'Browse plants and garden essentials at Nature Bloom Flower Nursery in Dharamshala.')
@section('content')
<div class="nb-wrap nb-list">
<a href="{{ route('home') }}">Home</a> <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.index') }}">Shop</a>
@if($category)
    <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.categories') }}">All Categories</a>
    @foreach($category->ancestors() as $parentCategory)
        <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.category', $parentCategory->slug) }}">{{ $parentCategory->name }}</a>
    @endforeach
    <span aria-hidden="true">&gt;</span> {{ $category->name }}
@endif
<h1>{{ $category?->name ?? 'Shop Plants' }}</h1>
@if($category?->description)
    <p>{{ $category->description }}</p>
@endif
<div class="nb-browse">
    <details class="nb-filter" open>
        <summary>
            <i data-lucide="search" aria-hidden="true"></i>
            Filters &amp; sorting
            <i data-lucide="chevron-down" aria-hidden="true"></i>
        </summary>
        <form action="{{ route('shop.index') }}">
            <label>Search
                <input type="search" name="q" placeholder="Search products" value="{{ request('q') }}">
            </label>
            <label>Category
                <select name="category">
                    <option value="">All categories</option>
                    @foreach($categories as $option)
                        <option value="{{ $option->slug }}" @selected($option->id === $category?->id)>{{ $option->pathLabel() }}</option>
                    @endforeach
                </select>
            </label>
            @unless(config('services.quote_only'))
                <div class="nb-price-range">
                    <label>Min price (₹)<input type="number" min="0" step=".01" name="min" value="{{ request('min') }}"></label>
                    <label>Max price (₹)<input type="number" min="0" step=".01" name="max" value="{{ request('max') }}"></label>
                </div>
            @endunless
            <label>Sort by
                <select name="sort">
                    @foreach(['newest'=>'Newest','name'=>'Name'] + (config('services.quote_only') ? [] : ['price_low'=>'Price: low to high','price_high'=>'Price: high to low']) as $key=>$label)
                        <option value="{{ $key }}" @selected(request('sort') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            @unless(config('services.quote_only'))
                <label class="nb-stock"><input type="checkbox" name="available" value="1" @checked(request('available'))> In stock only</label>
            @endunless
            <div class="nb-filter-actions">
                <button class="btn btn-primary">Apply filters</button>
                <a href="{{ route('shop.index') }}">Clear all</a>
            </div>
        </form>
    </details>
    <div>
        <span class="nb-result-count">{{ $products->total() }} {{ $products->total() === 1 ? 'product' : 'products' }}</span>
        <div class="nb-grid">
            @forelse($products as $product)
                <x-store.product-card :product="$product"/>
            @empty
                <div class="nb-no-results">
                    <i data-lucide="sprout" aria-hidden="true"></i>
                    <h2>No products found</h2>
                    <p>Try another category or change your filters.</p>
                    <a class="section-link" href="{{ route('shop.index') }}">Browse all products</a>
                </div>
            @endforelse
        </div>
        {{ $products->onEachSide(1)->links('components.store.pagination') }}
    </div>
</div>
</div>
@endsection
