@extends('layouts.error')

@section('title', 'We couldn’t find that page')
@section('message', 'The link may be old, or the page or plant may no longer be available.')
@section('search')
    <form action="{{ route('shop.index') }}" role="search">
        <input type="search" name="q" aria-label="Search products" placeholder="Search for a plant">
        <button class="btn btn-primary">Search</button>
    </form>
@endsection
