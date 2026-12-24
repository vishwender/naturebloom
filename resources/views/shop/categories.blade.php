@extends('layouts.store')
@section('title', ($parentCategory?->name ?? 'All Categories').' | Nature Bloom')
@section('content')
<div class="nb-wrap nb-list">
    <a href="{{ route('home') }}">Home</a> <span aria-hidden="true">&gt;</span>
    @if($parentCategory)
        <a href="{{ route('shop.categories') }}">All Categories</a>
        @foreach($parentCategory->ancestors() as $ancestor)
            <span aria-hidden="true">&gt;</span> <a href="{{ route('shop.category', $ancestor->slug) }}">{{ $ancestor->name }}</a>
        @endforeach
        <span aria-hidden="true">&gt;</span> {{ $parentCategory->name }}
    @else
        All Categories
    @endif
    <div class="nb-section">
        <h1>{{ $parentCategory?->name ?? 'All Categories' }}</h1>
        <a href="{{ route('shop.index', $parentCategory ? ['category' => $parentCategory->slug] : []) }}">
            {{ $parentCategory ? 'View all in this category' : 'View All Plants' }} →
        </a>
    </div>
    <div class="nb-categories nb-category-directory">
        @forelse($tiles as $category)
            <x-store.category-tile :category="$category" />
        @empty
            <p>No categories available yet.</p>
        @endforelse
    </div>
</div>
@endsection
