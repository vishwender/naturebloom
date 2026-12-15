@extends('layouts.store')

@section('title', 'Shipping Policy | Nature Bloom Flower Nursery')
@section('description', 'Local delivery information and checkout charges for Nature Bloom Flower Nursery orders.')

@section('content')
    <section class="section">
        <article class="container about-story">
            <h1 class="section-title">Shipping Policy</h1>

            <h2>Delivery area and timing</h2>
            <p>We offer local delivery from our nursery in Dharamshala, Himachal Pradesh. <a class="section-link" href="{{ route('contact.index') }}">Contact us</a> before ordering to confirm delivery to your PIN code and ask about timing.</p>

            <h2>Delivery charges</h2>
            @foreach(config('services.delivery_zones') as $zone)
                <p>{{ $zone['label'] }} — ₹{{ number_format($zone['charge']) }}</p>
            @endforeach
            <p>Distances are measured from the nursery. Pickup is free. For delivery beyond 12 km, please contact us before ordering.</p>

            <h2>Delivery details and order enquiries</h2>
            <p>Share your delivery address, PIN code and phone number with the nursery when confirming your order. You can add a landmark or delivery instructions in the order notes.</p>
            <p>If your delivery is delayed or arrives damaged or incomplete, <a class="section-link" href="{{ route('contact.index') }}">contact us</a> with your order number and details so we can help.</p>
        </article>
    </section>
@endsection
