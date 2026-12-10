@extends('layouts.store')


@section(
'title',
$category->name .
' | Nature Bloom Flower Nursery'
)


@section('content')


<section class="category-page-hero">

    <div class="container">

        <div class="category-page-grid">

            <div>

                <div class="breadcrumbs">

                    <a href="{{ route('home') }}">
                        Home
                    </a>

                    <span>/</span>

                    <a href="{{ route('shop.index') }}">
                        Shop
                    </a>

                    <span>/</span>

                    <span>
                        {{ $category->name }}
                    </span>

                </div>


                <p class="section-eyebrow">
                    Shop Collection
                </p>


                <h1>
                    {{ $category->name }}
                </h1>


                @if($category->description)

                <p>
                    {{ $category->description }}
                </p>

                @else

                <p>
                    Explore our carefully selected
                    {{ strtolower($category->name) }}.
                </p>

                @endif

            </div>


            @if($category->image)

            <div class="category-page-image">

                <img
                    src="{{ asset('storage/' . $category->image) }}"
                    alt="{{ $category->name }}">

            </div>

            @endif

        </div>

    </div>

</section>



<section class="section">

    <div class="container">

        <div class="category-toolbar">

            <span>

                {{ $products->total() }}
                products

            </span>


            <form method="GET">

                <select
                    name="sort"
                    class="shop-select"
                    onchange="this.form.submit()">

                    <option value="">
                        Newest
                    </option>

                    <option
                        value="price_low"
                        @selected(request('sort')==='price_low' )>

                        Price: Low to High

                    </option>

                    <option
                        value="price_high"
                        @selected(request('sort')==='price_high' )>

                        Price: High to Low

                    </option>

                    <option
                        value="name"
                        @selected(request('sort')==='name' )>

                        Name

                    </option>

                </select>

            </form>

        </div>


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

            <i data-lucide="sprout"></i>

            <h2>
                Products coming soon
            </h2>

            <p>
                We're preparing this Nature Bloom collection.
            </p>

        </div>

        @endif

    </div>

</section>


@endsection