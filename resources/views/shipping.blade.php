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
            <p>For WhatsApp orders, the nursery confirms the delivery charge with you before confirming your order. Nursery pickup is free. For cash on delivery and Razorpay orders, the charge is ₹100 for orders with a subtotal below ₹999. Delivery is free on orders with a subtotal of ₹999 or more.</p>

            <h2>Delivery details and order enquiries</h2>
            <p>Enter a complete address, PIN code and reachable phone number at checkout. You can add a landmark or delivery instructions in the order notes.</p>
            <p>If your delivery is delayed or arrives damaged or incomplete, <a class="section-link" href="{{ route('contact.index') }}">contact us</a> with your order number and details so we can help.</p>
        </article>
    </section>
@endsection
