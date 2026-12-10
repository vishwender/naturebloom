@extends('layouts.store')


@section(
'title',
($product->meta_title ?: $product->name)
. ' | Nature Bloom Flower Nursery'
)


@section(
'description',
$product->meta_description
?: $product->short_description
?: 'Shop ' . $product->name . ' from Nature Bloom Flower Nursery.'
)


@section('content')


<section class="product-page">

    <div class="container">


        {{-- BREADCRUMB --}}

        <div class="breadcrumbs product-breadcrumb">

            <a href="{{ route('home') }}">
                Home
            </a>

            <span>/</span>

            <a href="{{ route('shop.index') }}">
                Shop
            </a>


            @if($product->category)

            <span>/</span>

            <a
                href="{{ route(
                        'shop.category',
                        $product->category
                    ) }}">

                {{ $product->category->name }}

            </a>

            @endif


            <span>/</span>

            <span>
                {{ $product->name }}
            </span>

        </div>



        <div class="product-detail-grid">


            {{-- =====================================================
                PRODUCT GALLERY
            ====================================================== --}}

            <div class="product-gallery">

                @php

                $primaryImage =
                $product->images
                ->firstWhere(
                'is_primary',
                true
                )
                ?? $product->images->first();

                @endphp


                <div class="product-main-image">

                    @if($primaryImage)

                    <img
                        id="mainProductImage"
                        src="{{ asset(
                                'storage/' .
                                $primaryImage->image
                            ) }}"
                        alt="{{ $product->name }}">

                    @else

                    <div class="product-image-placeholder">

                        <i data-lucide="leaf"></i>

                    </div>

                    @endif

                </div>


                @if($product->images->count() > 1)

                <div class="product-thumbnails">

                    @foreach($product->images as $image)

                    <button
                        type="button"
                        class="product-thumbnail
                                    {{ $loop->first ? 'active' : '' }}"
                        data-image="{{ asset(
                                    'storage/' .
                                    $image->image
                                ) }}">

                        <img
                            src="{{ asset(
                                        'storage/' .
                                        $image->image
                                    ) }}"
                            alt="{{ $product->name }}">

                    </button>

                    @endforeach

                </div>

                @endif

            </div>



            {{-- =====================================================
                PRODUCT INFORMATION
            ====================================================== --}}

            <div class="product-detail-content">

                @if($product->category)

                <a
                    href="{{ route(
                            'shop.category',
                            $product->category
                        ) }}"
                    class="product-detail-category">

                    {{ $product->category->name }}

                </a>

                @endif


                <h1>
                    {{ $product->name }}
                </h1>


                <div class="product-detail-price">

                    @if($product->sale_price)

                    <strong>
                        ₹{{ number_format(
                                (float)
                                $product->sale_price
                            ) }}
                    </strong>

                    <span>
                        ₹{{ number_format(
                                (float)
                                $product->price
                            ) }}
                    </span>

                    @else

                    <strong>
                        ₹{{ number_format(
                                (float)
                                $product->price
                            ) }}
                    </strong>

                    @endif

                </div>


                @if($product->in_stock)

                <div class="stock-status in-stock">

                    <i data-lucide="check-circle-2"></i>

                    In Stock

                </div>

                @else

                <div class="stock-status out-stock">

                    Out of Stock

                </div>

                @endif


                @if($product->short_description)

                <p class="product-short-description">

                    {{ $product->short_description }}

                </p>

                @endif



                {{-- VARIANTS --}}

                @if($product->variants->count())

                <div class="product-option">

                    <label>
                        Choose option
                    </label>

                    <div class="variant-options">

                        @foreach($product->variants as $variant)

                        <label class="variant-option">

                            <input
                                type="radio"
                                name="variant"
                                value="{{ $variant->id }}"

                                @checked($loop->first)>

                            <span>

                                {{ $variant->name }}

                                @if($variant->price)

                                <small>

                                    ₹{{ number_format(
                                                    (float)
                                                    $variant->price
                                                ) }}

                                </small>

                                @endif

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                @endif



                {{-- QUANTITY + CART --}}

                <div class="product-cart-section">
                    <form method="POST" action="{{ route('cart.store') }}" class="product-cart-form">

                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">


                        @if($product->variants->count())

                        <div class="product-option">

                            <label>
                                Choose option
                            </label>

                            <div class="variant-options">

                                @foreach($product->variants as $variant)

                                <label class="variant-option">

                                    <input
                                        type="radio"
                                        name="variant_id"
                                        value="{{ $variant->id }}"
                                        @checked($loop->first)>

                                    <span>

                                        {{ $variant->name }}

                                        @if(
                                        $variant->sale_price
                                        || $variant->price
                                        )

                                        <small>

                                            ₹{{ number_format(
                                        (float) (
                                            $variant->sale_price
                                            ?? $variant->price
                                        )
                                    ) }}

                                        </small>

                                        @endif

                                    </span>

                                </label>

                                @endforeach

                            </div>

                        </div>

                        @endif


                        <div class="product-purchase">

                            <div class="quantity-selector">

                                <button
                                    type="button"
                                    class="quantity-minus"
                                    aria-label="Decrease quantity">

                                    −

                                </button>


                                <input
                                    type="number"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="99"
                                    aria-label="Quantity"
                                    class="quantity-input">


                                <button
                                    type="button"
                                    class="quantity-plus"
                                    aria-label="Increase quantity">

                                    +

                                </button>

                            </div>


                            <button
                                type="submit"
                                class="btn btn-primary product-cart-button"
                                @disabled(! $product->in_stock)>

                                <i data-lucide="shopping-bag"></i>

                                Add to Cart

                            </button>

                        </div>

                    </form>

                </div>
                @error('cart')

                <div class="cart-error">
                    {{ $message }}
                </div>

                @enderror


                <a
                    href="#"
                    class="whatsapp-order">

                    <i data-lucide="message-circle"></i>

                    Ask about this product

                </a>



                {{-- TRUST POINTS --}}

                <div class="product-trust">

                    <div>

                        <i data-lucide="leaf"></i>

                        <span>
                            Healthy plants
                        </span>

                    </div>

                    <div>

                        <i data-lucide="truck"></i>

                        <span>
                            Local delivery
                        </span>

                    </div>

                    <div>

                        <i data-lucide="shield-check"></i>

                        <span>
                            Carefully packed
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
    PLANT INFORMATION
===================================================== --}}

@if(
$product->plant_type
|| $product->sunlight
|| $product->watering
|| $product->difficulty
|| ! is_null($product->pet_friendly)
)

<section class="plant-care-section">

    <div class="container">

        <div>

            <p class="section-eyebrow">
                Plant Care
            </p>

            <h2 class="section-title">
                Know Your Plant
            </h2>

        </div>


        <div class="plant-care-grid">


            @if($product->sunlight)

            <div class="plant-care-card">

                <i data-lucide="sun"></i>

                <small>
                    Sunlight
                </small>

                <strong>
                    {{ $product->sunlight }}
                </strong>

            </div>

            @endif


            @if($product->watering)

            <div class="plant-care-card">

                <i data-lucide="droplets"></i>

                <small>
                    Watering
                </small>

                <strong>
                    {{ $product->watering }}
                </strong>

            </div>

            @endif


            @if($product->difficulty)

            <div class="plant-care-card">

                <i data-lucide="sprout"></i>

                <small>
                    Difficulty
                </small>

                <strong>
                    {{ $product->difficulty }}
                </strong>

            </div>

            @endif


            @if($product->plant_height)

            <div class="plant-care-card">

                <i data-lucide="ruler"></i>

                <small>
                    Height
                </small>

                <strong>
                    {{ $product->plant_height }}
                </strong>

            </div>

            @endif


            @if(! is_null($product->pet_friendly))

            <div class="plant-care-card">

                <i data-lucide="paw-print"></i>

                <small>
                    Pet Friendly
                </small>

                <strong>

                    {{ $product->pet_friendly
                            ? 'Yes'
                            : 'No'
                        }}

                </strong>

            </div>

            @endif


        </div>

    </div>

</section>

@endif



{{-- =====================================================
    DESCRIPTION
===================================================== --}}

@if($product->description)

<section class="section">

    <div class="container">

        <div class="product-description">

            <p class="section-eyebrow">
                About This Product
            </p>

            <h2 class="section-title">
                Product Details
            </h2>


            <div class="product-description-content">

                {!! nl2br(
                e($product->description)
                ) !!}

            </div>

        </div>

    </div>

</section>

@endif



{{-- =====================================================
    RELATED PRODUCTS
===================================================== --}}

@if($relatedProducts->count())

<section class="section section-soft">

    <div class="container">

        <div class="section-header">

            <div>

                <p class="section-eyebrow">
                    You may also like
                </p>

                <h2 class="section-title">
                    Related Products
                </h2>

            </div>

        </div>


        <div class="shop-product-grid">

            @foreach($relatedProducts as $relatedProduct)

            <x-store.product-card
                :product="$relatedProduct" />

            @endforeach

        </div>

    </div>

</section>

@endif


@endsection
