@extends('layouts.store')

@section('title', 'Contact Us | Nature Bloom Flower Nursery')
@section('description', 'Get in touch with Nature Bloom Flower Nursery about plants, gardening essentials or your order.')

@section('content')
<section class="section">
    <div class="container">
        <p class="section-eyebrow">Let’s talk plants</p>
        <h1 class="section-title">Get in touch.</h1>
        <p>Have a question about a plant or your order? Send us a message.</p>
        <div class="about-grid contact-layout">
            <form method="POST" action="{{ route('contact.store') }}" class="checkout-card">
                @csrf
                @if(session('success'))
                    <p class="contact-success" role="status">{{ session('success') }}</p>
                @endif
                <p>Fields marked * are required.</p>
                @foreach(['name' => ['Your name', 'text', 255], 'email' => ['Email address', 'email', 255], 'phone' => ['Phone (optional)', 'tel', 20], 'subject' => ['Subject', 'text', 255]] as $field => [$label, $type, $limit])
                    <div class="checkout-field">
                        <label for="contact-{{ $field }}">{{ $label }}{{ $field !== 'phone' ? ' *' : '' }}</label>
                        <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" maxlength="{{ $limit }}"
                            @required($field !== 'phone')
                            @if(in_array($field, ['name', 'email', 'phone'])) autocomplete="{{ $field === 'phone' ? 'tel' : $field }}" @endif
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)
                            <p id="{{ $field }}-error" class="contact-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
                <div class="checkout-field">
                    <label for="contact-message">Your message *</label>
                    <textarea id="contact-message" name="message" rows="6" maxlength="5000" required
                        @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')
                        <p id="message-error" class="contact-error">{{ $message }}</p>
                    @enderror
                </div>
                <p>We’ll use your contact details to respond to your enquiry. Please don’t include payment details.</p>
                <button type="submit" class="btn btn-primary">Send message <span aria-hidden="true">→</span></button>
            </form>
            <div>
                <aside class="about-value">
                    <i data-lucide="messages-square" aria-hidden="true"></i>
                    <h2>How can we help?</h2>
                    <p>Tell us what you’re looking to grow, ask about our collection, or share a question about an order.</p>
                    <p>For order enquiries, include your order number so we can help you more easily.</p>
                    <a href="{{ route('shop.index') }}" class="section-link">Explore the shop →</a>
                    <x-store.whatsapp-enquiry />
                </aside>
                <section id="directions" class="contact-map" aria-labelledby="directions-title">
                    @php($nurseryAddress = config('services.nursery.address'))
                    <h2 id="directions-title">Visit Our Nursery</h2>
                    <p>{{ $nurseryAddress }}</p>
                    <p>Open {{ config('services.nursery.hours') }}</p>
                    <iframe
                        title="Map of Nature Bloom Flower Nursery"
                        src="https://maps.google.com/maps?q=32.1593513%2C76.3175955&amp;z=17&amp;output=embed"
                        loading="lazy"
                        allowfullscreen
                    ></iframe>
                    <a target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/place/Nature+Bloom+flower+Nursery/@32.1593513,76.3175955,17z/data=!4m5!3m4!1s0x391b45b3aa5663ff:0xbff79f156bee289c!8m2!3d32.1593513!4d76.3175955" class="section-link">Open in Google Maps →</a>
                </section>
            </div>
        </div>
    </div>
</section>
@endsection
