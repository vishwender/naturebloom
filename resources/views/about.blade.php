@extends('layouts.store')

@section('title', 'About Us | Nature Bloom Flower Nursery')
@section('description', 'Visit Nature Bloom Flower Nursery in Dharamshala, Himachal Pradesh, for indoor and outdoor plants, seasonal flowers and gardening advice.')

@section('content')
<section class="section container about-story" aria-labelledby="about-title">
    <h1 id="about-title" class="section-title">About Us</h1>
    <p>Nature Bloom Flower Nursery is an owner-operated nursery in Dharamshala, Himachal Pradesh. We grow and sell indoor and outdoor plants as well as seasonal flowers.</p>
    <p>Tell us how much sunlight your balcony or garden gets, and we’ll help you choose plants that suit the space. We also stock pots and gardening supplies and offer garden design and maintenance.</p>
    <div class="about-actions">
        <a href="{{ route('shop.index') }}" class="nb-btn">Shop Plants</a>
        <a href="{{ route('contact.index') }}#directions" class="nb-btn outline">Get Directions</a>
    </div>
</section>
@endsection
