@extends('layouts.store')

@section('title', 'About Us | Nature Bloom Flower Nursery')
@section('description', 'Meet Nature Bloom, a local, owner-operated nursery bringing plants, pots and gardening essentials to greener homes.')

@section('content')
<section class="section about-hero" aria-labelledby="about-title">
    <div class="container about-grid">
        <div>
            <p class="section-eyebrow">Rooted in a love for growing</p>
            <h1 id="about-title" class="section-title">A little more green.<br>A little more joy.</h1>
            <p class="about-intro">At Nature Bloom Flower Nursery, we believe there is room for nature in every home.</p>
            <p>From a first windowsill plant to a garden full of possibilities, we’re here to help you find something you’ll love to grow.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Explore our collection <span aria-hidden="true">→</span></a>
        </div>
        <figure class="about-photo">
            <img
                src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=85"
                alt="Green plants growing together in a nursery"
                width="1200"
                height="900">
            <figcaption>Plants for a happier home and a greener tomorrow.</figcaption>
        </figure>
    </div>
</section>

<section class="section section-soft" aria-labelledby="about-story">
    <div class="container about-story">
        <p class="section-eyebrow">Our story</p>
        <h2 id="about-story" class="section-title">Your local place to grow.</h2>
        <p>Nature Bloom is a local, owner-operated nursery with a simple purpose: to bring people closer to plants. We bring together plants, pots and gardening essentials so you can make your own corner of the world a little greener.</p>
        <p>We love the small moments that come with growing: a new leaf, a flower opening, a quiet morning tending to your plants. Whether you’re just getting started or have been gardening for years, you’re welcome here.</p>
    </div>
</section>

<section class="section" aria-labelledby="about-values">
    <div class="container">
        <div class="section-header">
            <div>
                <p class="section-eyebrow">What matters to us</p>
                <h2 id="about-values" class="section-title">Good things take care.</h2>
            </div>
        </div>
        <div class="about-values">
            <article class="about-value">
                <i data-lucide="sprout" aria-hidden="true"></i>
                <h3>A love for plants</h3>
                <p>Plants are at the heart of what we do, from flowering favourites to greenery for your everyday spaces.</p>
            </article>
            <article class="about-value">
                <i data-lucide="heart-handshake" aria-hidden="true"></i>
                <h3>A personal connection</h3>
                <p>As an owner-operated nursery, we value the people and the gardens that make our community grow.</p>
            </article>
            <article class="about-value">
                <i data-lucide="sun" aria-hidden="true"></i>
                <h3>Everyday greener living</h3>
                <p>A balcony, a desk or a garden: even a small space can be the start of something beautiful.</p>
            </article>
        </div>
        <div class="about-invitation">
            <h2 class="section-title">Find your next green companion.</h2>
            <p>Discover plants, pots and the possibilities waiting to take root.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse the shop <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
@endsection
