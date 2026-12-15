@extends('layouts.store')

@section('title', 'About Us | Nature Bloom Flower Nursery')
@section('description', 'Visit Nature Bloom Flower Nursery in Dharamshala, Himachal Pradesh, for indoor and outdoor plants, seasonal flowers and gardening advice.')

@section('content')
<section class="section container about-story" aria-labelledby="about-title">
    <h1 id="about-title" class="section-title">About Us</h1>
    <p><strong>Welcome to Nature Bloom Flower Nursery – Bringing Nature Closer to You</strong></p>

    <p>Established in 2018, Nature Bloom Flower Nursery is located in the beautiful surroundings of Village Masrerh, Tehsil Dharamshala, District Kangra, Himachal Pradesh. Since our beginning, we have been dedicated to nurturing nature and spreading the beauty of greenery.</p>

    <p>We believe that plants are more than just decorations. They bring life, freshness, happiness and positivity to every space.</p>
    <p>Our nursery offers a wide variety of beautiful flowering plants, ornamental plants, indoor and outdoor plants, seasonal flowers and gardening essentials.</p>

    <p>Our passion is to make gardening easy and enjoyable for everyone, whether you are a home gardener, a plant lover, a landscaping professional or simply someone who loves nature.</p>

    <h2>Our Mission</h2>
    <p>To promote greenery, encourage gardening and make quality plants accessible to everyone at reasonable prices.</p>

    <h2>Our Vision</h2>
    <p>To create a greener and healthier environment by inspiring people to connect with nature and make plants a part of their everyday lives.</p>

    <h2>Why Choose Us?</h2>
    <ul>
        <li>Wide variety of flowering and ornamental plants.</li>
        <li>Quality and healthy plants.</li>
        <li>Reasonable and affordable prices.</li>
        <li>Friendly guidance and customer support.</li>
        <li>Passionate knowledge of plants and gardening.</li>
    </ul>

    <p><strong>Let’s grow together for a greener tomorrow.</strong></p>

    <div class="about-actions">
        <a href="{{ route('shop.index') }}" class="nb-btn">Shop Plants</a>
        <a href="{{ route('contact.index') }}#directions" class="nb-btn outline">Get Directions</a>
    </div>
</section>
@endsection
