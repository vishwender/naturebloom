@extends('layouts.store')

@section('title', 'Privacy Policy | Nature Bloom Flower Nursery')
@section('description', 'How Nature Bloom Flower Nursery handles information from accounts, orders and enquiries.')

@section('content')
    <section class="section">
        <article class="container about-story">
            <h1 class="section-title">Privacy Policy</h1>
            <p>This policy describes how Nature Bloom Flower Nursery uses information when you shop, create an account or contact us.</p>

            <h2>Information you provide</h2>
            <p>We collect the account details you enter when registering, the contact and delivery details you provide at checkout, and any information you include in an enquiry. Signed-in customers can save delivery details and view their order history.</p>

            <h2>How we use your information</h2>
            <p>We use this information to maintain your account, process and deliver orders, resolve payment and order issues, and respond to messages. We may use order records for accounting and legal obligations.</p>

            <h2>Payments, cookies and third-party services</h2>
            <p>If you choose WhatsApp checkout, we save your order and open WhatsApp with your order details, name, mobile number, delivery information and notes in a prefilled link. Review the message before sending it.</p>
            <p>Razorpay processes online payments. The store records payment references and status. Session cookies keep your cart and sign-in working. The contact page embeds Google Maps, and external sites you visit through our links have their own privacy policies.</p>

            <h2>Privacy enquiries</h2>
            <p>You can update saved delivery details in your account. For questions about the information we hold or requests to access, correct or delete it, <a class="section-link" href="{{ route('contact.index') }}">contact us</a>.</p>
        </article>
    </section>
@endsection
