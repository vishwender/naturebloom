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


@push('seo')
@php
$schema=['@context'=>'https://schema.org','@type'=>'Product','name'=>$product->name,'description'=>$product->short_description ?: $product->name,'offers'=>['@type'=>'Offer','priceCurrency'=>'INR','price'=>$product->current_price,'url'=>url()->current(),'availability'=>'https://schema.org/'.($product->in_stock?'InStock':'OutOfStock')]];
if ($product->price_on_request) {
    unset($schema['offers']);
}
if($product->display_image){ $schema['image']=asset('storage/'.$product->display_image->image); }
@endphp
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($schema) !!}</script>
@endpush
@section('content')


<section class="product-page">

    <div class="container">


        {{-- BREADCRUMB --}}

        <div class="breadcrumbs product-breadcrumb">

            <a href="{{ route('home') }}">
                Home
            </a>

            <span aria-hidden="true">&gt;</span>

            <a href="{{ route('shop.index') }}">
                Shop
            </a>


            @if($product->category)
                @foreach([...$product->category->ancestors(), $product->category] as $crumb)
                    <span aria-hidden="true">&gt;</span>
                    <a href="{{ route('shop.category', $crumb->slug) }}">{{ $crumb->name }}</a>
                @endforeach
            @endif


            <span aria-hidden="true">&gt;</span>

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
                        id="mainProductImage" tabindex="0" role="button" aria-label="Zoom product image" data-zoom
                        src="{{ asset(
                                'storage/' .
                                $primaryImage->image
                            ) }}"
                        alt="{{ $product->name }}">

                    <p id="missing-option-photo" hidden>No photo available for this option.</p>
                    @else

                    <x-store.plant-illustration :slug="$product->slug" :name="$product->name"/>

                    @endif

                </div>


                @if($product->images->count() > 1 || $primaryImage?->product_variant_id)

                <div class="product-thumbnails">

                    @foreach($product->images as $image)

                    <button
                        type="button"
                        @if($product->images->count() === 1) hidden @endif
                        data-gallery-option="{{ $image->product_variant_id }}"
                        data-primary="{{ (int) $image->is_primary }}"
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


                @if($product->price_on_request)
                    <p><strong>Price on request</strong> · The unit price may vary with the quantity you order.</p>
                @else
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


                @endif

                @if($product->short_description)

                <p class="product-short-description">

                    {{ $product->short_description }}

                </p>

                @endif




                <div class="product-cart-section">
                    <form method="POST" action="{{ route('cart.store') }}" class="product-cart-form">

                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">


                        @if($product->variants->count())

                        <div class="product-option">

                            <div class="variant-options" role="group" aria-label="Product variants">
                                @foreach($product->variants as $variant)

                                <label class="variant-option" title="{{ $variant->name }}">

                                    <input
                                        type="radio"
                                        name="variant_id"
                                        aria-label="{{ $variant->name }}"
                                        value="{{ $variant->id }}"
                                        data-name="{{ $variant->name }}" @unless($product->price_on_request) data-price="{{ $variant->sale_price ?? $variant->price ?? $product->current_price }}" @endunless @disabled(!config('services.quote_only') && !$variant->stock_quantity) @checked(config('services.quote_only') ? request()->integer('colour') === $variant->id : $variant->id===$product->variants->firstWhere('stock_quantity','>',0)?->id)>

                                    <span @class(['colour-only' => $variant->colour && $product->price_on_request])>
                                        @if($variant->colour)
                                            <i class="option-swatch" aria-hidden="true" style="background-color: {{ $variant->colour }}"></i>
                                        @endif
                                        @if(!$variant->colour || !$product->price_on_request)
                                            {{ $variant->name }}
                                        @endif
                                        @if(!config('services.quote_only') && !$variant->stock_quantity)
                                            <small>Out of stock</small>
                                        @endif

                                        @if(!$product->price_on_request && ($variant->sale_price || $variant->price))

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

                            @if($product->price_on_request && $product->variants->whereNotNull('colour')->isNotEmpty())
                                <p class="chosen-colour" id="chosen-colour" aria-live="polite">Tap a colour to choose it.</p>
                            @endif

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
                                @disabled(! $product->price_on_request && ! $product->in_stock)>

                                <i data-lucide="shopping-bag"></i>

                                Add to Cart

                            </button>

                        </div>

                    </form>

                </div>


                <x-store.whatsapp-enquiry :product-name="$product->name" />



                <p><a href="{{ route('shipping') }}">Delivery information</a> · <a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat('Hello Nature Bloom! I have a question about '.$product->name.' '.url()->current()) }}">Ask about this product</a></p>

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


        <div class="nb-grid">

            @foreach($relatedProducts as $relatedProduct)

            <x-store.product-card
                :product="$relatedProduct" />

            @endforeach

        </div>

    </div>

</section>

@endif


@endsection
