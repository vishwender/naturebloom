@extends('layouts.store')


@section('title', 'Nature Bloom Flower Nursery | Bring Nature Home')


@section('content')

{{-- =====================================================
    HERO
===================================================== --}}

<section class="hero">

    <div class="container hero-grid">

        <div class="hero-content">

            <p class="section-eyebrow">
                Plants make a happier home
            </p>

            <h1>
                Bring Nature
                <br>
                Home
            </h1>

            <p class="hero-description">

                Beautiful plants, pots and gardening essentials
                from a local nursery.

                Healthier homes, greener tomorrows.

            </p>


            <div class="hero-actions">

                <a
                    href="#shop"
                    class="btn btn-primary">

                    Shop Plants
                    →

                </a>

                <a
                    href="#nursery"
                    class="btn btn-light">

                    📍 Visit Our Nursery

                </a>

            </div>


            <div class="hero-benefits">

                <div>
                    <strong>🌿 Healthy Plants</strong>
                    <span>Guaranteed quality</span>
                </div>

                <div>
                    <strong>🪴 Local Nursery</strong>
                    <span>Expertise & advice</span>
                </div>

                <div>
                    <strong>🌱 Greener Living</strong>
                    <span>For every home</span>
                </div>

            </div>

        </div>


        <div class="hero-image">

            <img
                src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=85"
                alt="Beautiful plant nursery">

            <div class="hero-note">

                Good Plants
                <br>

                <strong>
                    Brighter Days
                </strong>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
    CATEGORIES
===================================================== --}}

<section
    class="section"
    id="shop">

    <div class="container">

        <div class="section-header">

            <div>

                <p class="section-eyebrow">
                    Explore our range
                </p>

                <h2 class="section-title">
                    Shop by Category
                </h2>

            </div>

            <a
                href="{{ route('shop.index') }}"
                class="section-link">

                View all →

            </a>

        </div>

        <div class="category-grid">

            @foreach($categories as $category)

            <a
                href="{{ route('shop.category', $category) }}"
                class="category-card">

                <div class="category-image">

                    @if($category->image)

                    <img
                        src="{{ asset('storage/' . $category->image) }}"
                        alt="{{ $category->name }}">

                    @else

                    <div class="image-placeholder">
                        <i data-lucide="leaf"></i>
                    </div>

                    @endif

                </div>

                <div class="category-body">

                    <h3>
                        {{ $category->name }}
                    </h3>

                    <p>
                        {{ $category->description ?? 'Explore our collection' }}
                    </p>

                    <span>
                        Explore →
                    </span>

                </div>

            </a>

            @endforeach

        </div>

    </div>

</section>


{{-- =====================================================
    BEST SELLERS
===================================================== --}}

<section class="section section-soft">

    <div class="container">

        <div class="section-header">

            <div>

                <p class="section-eyebrow">
                    Customer favourites
                </p>

                <h2 class="section-title">
                    Best Sellers
                </h2>

            </div>


            <a
                href="{{ route('shop.index') }}"
                class="section-link">

                View all →

            </a>

        </div>


        <div class="best-sellers-layout">

            <div class="product-grid">

                @forelse($bestSellers as $product)

                <x-store.product-card
                    :product="$product" />

                @empty

                <div class="empty-products">

                    <i data-lucide="leaf"></i>

                    <p>
                        No best sellers added yet.
                    </p>

                </div>

                @endforelse

            </div>


            <div class="promo-card">

                <div>

                    <p class="section-eyebrow">
                        Green homes, happier days
                    </p>

                    <h2>
                        Plants under
                        <span>₹499</span>
                    </h2>

                    <p>
                        Beautiful, hardy plants for every space.
                    </p>

                    <a
                        href="{{ route('shop.index', ['max_price' => 499]) }}"
                        class="btn btn-primary">

                        Shop Now →

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
    WHY US
===================================================== --}}

<section class="section">

    <div class="container">

        <p class="section-eyebrow">
            Why choose Nature Bloom Flower Nursery
        </p>

        <h2 class="section-title">
            Why Buy From Us
        </h2>


        <div class="benefit-grid">

            <div class="benefit-card">

                <span>🌿</span>

                <h3>
                    Nursery-grown plants
                </h3>

                <p>
                    Healthy, strong plants grown and selected with care.
                </p>

            </div>


            <div class="benefit-card">

                <span>📦</span>

                <h3>
                    Carefully packed
                </h3>

                <p>
                    Safe and secure packaging for every order.
                </p>

            </div>


            <div class="benefit-card">

                <span>🚚</span>

                <h3>
                    Local delivery
                </h3>

                <p>
                    Convenient delivery in supported local areas.
                </p>

            </div>


            <div class="benefit-card">

                <span>🪴</span>

                <h3>
                    Gardening advice
                </h3>

                <p>
                    Helpful guidance from people who work with plants every day.
                </p>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
    NEW ARRIVALS
===================================================== --}}

<section class="section section-soft">

    <div class="container">

        <div class="section-header">

            <div>

                <p class="section-eyebrow">
                    Fresh from our nursery
                </p>

                <h2 class="section-title">
                    New Arrivals
                </h2>

            </div>


            <a
                href="{{ route('shop.index') }}"
                class="section-link">

                View all →

            </a>

        </div>


        <div class="product-grid">

            @forelse($newArrivals as $product)

            <x-store.product-card
                :product="$product" />

            @empty

            <div class="empty-products">

                <i data-lucide="sprout"></i>

                <p>
                    No new arrivals added yet.
                </p>

            </div>

            @endforelse

        </div>

    </div>

</section>

{{-- =====================================================
    STORY
===================================================== --}}

<section
    class="story-section"
    id="nursery">

    <div class="story-image">

        <img
            src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1400&q=85"
            alt="Our nursery">

    </div>


    <div class="story-content">

        <p class="section-eyebrow">
            Our Story
        </p>

        <h2 class="section-title">
            Growing plants
            <br>
            with care
        </h2>

        <p>

            We believe plants make life better.

            Our nursery grows and carefully selects healthy plants,
            pots and gardening essentials to help create greener,
            happier homes.

        </p>


        <div class="story-stats">

            <div>

                <strong>
                    5+
                </strong>

                <span>
                    Years growing
                </span>

            </div>


            <div>

                <strong>
                    10K+
                </strong>

                <span>
                    Happy customers
                </span>

            </div>


            <div>

                <strong>
                    1000+
                </strong>

                <span>
                    Products
                </span>

            </div>

        </div>


        <a
            href="#"
            class="btn btn-primary">

            Our Story →

        </a>

    </div>

</section>


{{-- =====================================================
    SERVICES
===================================================== --}}

<section class="section">

    <div class="container">

        <div class="section-header">

            <div>

                <p class="section-eyebrow">
                    Our Services
                </p>

                <h2 class="section-title">
                    Greener Spaces,
                    Brighter Lives
                </h2>

            </div>

        </div>


        <div class="service-grid">

            <article class="service-card">

                <img
                    src="https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=900&q=80"
                    alt="Garden setup">

                <div>

                    <h3>
                        Garden Setup
                    </h3>

                    <p>
                        Complete garden setup for homes and offices.
                    </p>

                </div>

            </article>


            <article class="service-card">

                <img
                    src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=900&q=80"
                    alt="Landscaping">

                <div>

                    <h3>
                        Landscaping
                    </h3>

                    <p>
                        Beautiful and sustainable landscapes.
                    </p>

                </div>

            </article>


            <article class="service-card">

                <img
                    src="https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?auto=format&fit=crop&w=900&q=80"
                    alt="Plant maintenance">

                <div>

                    <h3>
                        Plant Maintenance
                    </h3>

                    <p>
                        Regular professional care for healthier plants.
                    </p>

                </div>

            </article>


            <article class="service-card">

                <img
                    src="https://images.unsplash.com/photo-1493552152660-f915ab47ae9d?auto=format&fit=crop&w=900&q=80"
                    alt="Balcony garden">

                <div>

                    <h3>
                        Balcony Gardens
                    </h3>

                    <p>
                        Turn your balcony into a beautiful green retreat.
                    </p>

                </div>

            </article>

        </div>

    </div>

</section>

{{-- =====================================================
    LIFE IN GREEN
===================================================== --}}

<section class="section instagram-section">

    <div class="container">

        <div class="section-header">

            <div>

                <p class="section-eyebrow">
                    Get inspired
                </p>

                <h2 class="section-title">
                    Life in Green
                </h2>

            </div>


            <a
                href="#"
                class="instagram-link">

                <i data-lucide="instagram"></i>

                Follow Nature Bloom

            </a>

        </div>


        <div class="instagram-grid">

            <a href="#" class="instagram-card">

                <img
                    src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=800&q=80"
                    alt="Nature Bloom plants">

            </a>


            <a href="#" class="instagram-card">

                <img
                    src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=800&q=80"
                    alt="Flower nursery">

            </a>


            <a href="#" class="instagram-card">

                <img
                    src="https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=800&q=80"
                    alt="Potted plants">

            </a>


            <a href="#" class="instagram-card">

                <img
                    src="https://images.unsplash.com/photo-1497250681960-ef046c08a56e?auto=format&fit=crop&w=800&q=80"
                    alt="Green plants">

            </a>


            <a href="#" class="instagram-card">

                <img
                    src="https://images.unsplash.com/photo-1592150621744-aca64f48394a?auto=format&fit=crop&w=800&q=80"
                    alt="Garden plants">

            </a>

        </div>

    </div>

</section>

@endsection