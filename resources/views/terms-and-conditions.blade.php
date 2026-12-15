@extends('layouts.store')

@section('title', 'Terms & Conditions | Nature Bloom Flower Nursery')
@section('description', 'Terms for ordering plants and gardening supplies from Nature Bloom Flower Nursery.')

@section('content')
    <section class="section">
        <article class="container about-story">
            <h1 class="section-title">Terms &amp; Conditions</h1>
            <p>These terms apply to orders placed through the Nature Bloom Flower Nursery website.</p>

            <h2>Products and availability</h2>
            <p>Live plants can vary naturally in size, colour and shape. Check the product description and selected variant before ordering. Availability is checked during checkout.</p>

            <h2>Orders and payment</h2>
            <p>Prices are shown in Indian rupees. Review your items, delivery details and total before placing your order. WhatsApp orders await nursery confirmation of availability, delivery charges and payment details. Opening WhatsApp alone does not confirm an order. Checkout also offers cash on delivery and online payment through Razorpay. Keep your order number for any enquiries.</p>

            <h2 id="refunds">Changes, cancellations and refund enquiries</h2>
            <p>If you need to change or cancel an order, contact us as soon as possible. For damaged, incorrect or missing items, send your order number and describe the issue so we can review it. Photos can help us assess damage. Your rights under applicable consumer protection law apply.</p>

            <p>See our <a class="section-link" href="{{ route('shipping') }}">shipping policy</a> for delivery information or <a class="section-link" href="{{ route('contact.index') }}">contact us</a> for help with an order.</p>
        </article>
    </section>
@endsection
