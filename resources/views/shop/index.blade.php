@extends('layouts.store')


@section(
'title',
'Shop Plants & Gardening Products | Nature Bloom Flower Nursery'
)


@section('content')


{{-- =====================================================
    PAGE HEADER
===================================================== --}}

<section class="shop-hero">

    <div class="container">

        <div class="shop-hero-inner">

            <p class="section-eyebrow">
                Nature Bloom Flower Nursery
            </p>

            <h1>
                Shop Plants & Garden Essentials
            </h1>

            <p>
                Discover healthy plants, beautiful planters
                and everything you need to grow greener spaces.
            </p>

        </div>

    </div>

</section>



{{-- =====================================================
    SHOP
===================================================== --}}

<section class="section shop-section">

    <div class="container">


        {{-- SEARCH --}}

        <form
            method="GET"
            action="{{ route('shop.index') }}"
            class="shop-toolbar">

            <div class="shop-search">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search plants, pots, seeds...">

            </div>


            <select
                name="category"
                class="shop-select"
                onchange="this.form.submit()">

                <option value="">
                    All Categories
                </option>

                @foreach($categories as $category)

                <option
                    value="{{ $category->slug }}"
                    @selected(
                    request('category')===$category->slug
                    )>

                    {{ $category->name }}

                </option>

                @endforeach

            </select>


            <select
                name="sort"
                class="shop-select"
                onchange="this.form.submit()">

                <option value="">
                    Newest
                </option>

                <option
                    value="price_low"
                    @selected(
                    request('sort')==='price_low'
                    )>

                    Price: Low to High

                </option>

                <option
                    value="price_high"
                    @selected(
                    request('sort')==='price_high'
                    )>

                    Price: High to Low

                </option>

                <option
                    value="name"
                    @selected(
                    request('sort')==='name'
                    )>

                    Name

                </option>

            </select>


            <button
                type="submit"
                class="btn btn-primary">

                Search

            </button>

        </form>



        {{-- RESULTS HEADER --}}

        <div class="shop-results-header">

            <p>

                Showing

                <strong>
                    {{ $products->total() }}
                </strong>

                products

            </p>


            @if(
            request('q')
            || request('category')
            || request('sort')
            )

            <a
                href="{{ route('shop.index') }}"
                class="clear-filter">

                Clear filters

            </a>

            @endif

        </div>



        {{-- PRODUCTS --}}

        @if($products->count())

        <div class="shop-product-grid">

            @foreach($products as $product)

            <x-store.product-card
                :product="$product" />

            @endforeach

        </div>


        <div class="shop-pagination">

            {{ $products->links('components.store.pagination') }}

        </div>

        @else

        <div class="empty-shop">

            <i data-lucide="leaf"></i>

            <h2>
                No products found
            </h2>

            <p>
                Try another search or browse all products.
            </p>

            <a
                href="{{ route('shop.index') }}"
                class="btn btn-primary">

                View All Products

            </a>

        </div>

        @endif

    </div>

</section>


@endsection