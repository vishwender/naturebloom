@extends('layouts.store')
@section('title', 'All Categories | Nature Bloom')
@section('content')
<div class="nb-wrap nb-list">
    <a href="{{ route('home') }}">Home</a> <span aria-hidden="true">&gt;</span> All Categories
    <div class="nb-section">
        <h1>All Categories</h1>
        <a href="{{ route('shop.index') }}">View All Plants →</a>
    </div>
    <div class="nb-categories nb-category-directory">
        @forelse($categories as $category)
            <x-store.category-tile :category="$category" />
        @empty
            <p>No categories available yet.</p>
        @endforelse
    </div>
</div>
@endsection
