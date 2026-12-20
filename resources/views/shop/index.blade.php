@extends('layouts.store')
@section('title',($category?->name ?? 'Shop Plants').' | Nature Bloom')
@section('description',$category?->description ?: 'Browse plants and garden essentials at Nature Bloom Flower Nursery in Dharamshala.')
@section('content')
<div class="nb-wrap nb-list">
<a href="{{ route('home') }}">Home</a> <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.index') }}">Shop</a>
@if($category)
    <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.categories') }}">All Categories</a>
    @if($category->parent_id && ($parentCategory = $categories->firstWhere('id', $category->parent_id)))
        <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.category', $parentCategory->slug) }}">{{ $parentCategory->name }}</a>
    @endif
    <span aria-hidden="true">&gt;</span> {{ $category->name }}
@endif
<h1>{{ $category?->name ?? 'Shop Plants' }}</h1>
<p>{{ $category?->description }}</p>
<div class="nb-browse">
<details class="nb-filter" open><summary>Filters &amp; sorting</summary>
<form action="{{ route('shop.index') }}">
<label>Search<input type="search" name="q" value="{{ request('q') }}"></label>
<label>Category<select name="category"><option value="">All categories</option>
@foreach($categories as $option)<option value="{{ $option->slug }}" @selected($option->id===$category?->id)>{{ $option->name }}</option>@endforeach</select></label>
@unless(config('services.quote_only'))
<label>Minimum price (₹)<input type="number" min="0" step=".01" name="min" value="{{ request('min') }}"></label>
<label>Maximum price (₹)<input type="number" min="0" step=".01" name="max" value="{{ request('max') }}"></label>
@endunless
<label><input type="checkbox" name="available" value="1" @checked(request('available'))> In stock only</label>
<label>Sort by<select name="sort">@foreach(['newest'=>'Newest','name'=>'Name'] + (config('services.quote_only') ? [] : ['price_low'=>'Price: low to high','price_high'=>'Price: high to low']) as $key=>$label)<option value="{{ $key }}" @selected(request('sort')===$key)>{{ $label }}</option>@endforeach</select></label>
<button class="nb-btn">Apply filters</button><a href="{{ route('shop.index') }}">Clear all</a>
</form></details>
<div><p>{{ $products->total() }} products</p>
<div class="nb-grid">@forelse($products as $product)<x-store.product-card :product="$product"/>@empty<p>No products found. Try another search.</p>@endforelse</div>
{{ $products->onEachSide(1)->links('components.store.pagination') }}
</div></div></div>
@endsection
