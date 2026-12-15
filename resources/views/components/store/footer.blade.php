@php($site = config('services.nursery'))
<footer class="nb-footer">
<div class="nb-wrap">
<div><a class="nb-logo" href="{{ route('home') }}"><img src="{{ asset('nature-bloom-logo.jpg') }}" width="58" height="58" alt=""><span>Nature Bloom<small>Flower Nursery</small><em>Bringing Nature Closer to You</em></span></a>
<p>A local nursery in Dharamshala, Himachal Pradesh, offering plants, flowers and garden essentials.</p>
<nav class="footer-social" aria-label="Social media">
    <a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat() }}" aria-label="WhatsApp"><x-store.chat-icon/></a>
    @if($site['instagram'])
        <a target="_blank" rel="noopener noreferrer" href="{{ $site['instagram'] }}" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="none" stroke="url(#footer-instagram)" stroke-width="2" aria-hidden="true">
                <defs>
                    <linearGradient id="footer-instagram" x1="0%" y1="100%" x2="80%" y2="0%">
                        <stop stop-color="#ff8500"/>
                        <stop offset=".5" stop-color="#e1306c"/>
                        <stop offset="1" stop-color="#833ab4"/>
                    </linearGradient>
                </defs>
                <rect x="3" y="3" width="18" height="18" rx="5" />
                <circle cx="12" cy="12" r="4" />
                <circle cx="17.5" cy="6.5" r="1" fill="#a52aa5" stroke="none" />
            </svg>
        </a>
    @endif
    @if($site['facebook'])
        <a target="_blank" rel="noopener noreferrer" href="{{ $site['facebook'] }}" aria-label="Facebook">
            <svg viewBox="0 0 24 24" fill="#0866ff" aria-hidden="true">
                <path d="M14 21v-8h3l.5-3H14V8c0-1 .3-2 2-2h2V3h-3c-3 0-5 2-5 5v2H7v3h3v8z" />
            </svg>
        </a>
    @endif
    @if($site['youtube'])
        <a target="_blank" rel="noopener noreferrer" href="{{ $site['youtube'] }}" aria-label="YouTube">
            <svg viewBox="0 0 24 24" fill="#ff0000" aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="4" />
                <path d="m10 9 5 3-5 3z" fill="white" />
            </svg>
        </a>
    @endif
</nav>
</div>
<div><strong>Quick Links</strong>
<a href="{{ route('home') }}">Home</a><a href="{{ route('shop.index') }}">Shop Plants</a>
<a href="{{ route('shop.category', 'flowering-plants') }}">Flowering Plants</a><a href="{{ route('home') }}#services">Garden Services</a><a href="{{ route('about') }}">About Us</a></div>
<div><strong>Shop by Category</strong>
@foreach($navigation->take(7) as $link)<a href="{{ route('shop.category',$link->slug) }}">{{ $link->name }}</a>@endforeach</div>
<div><strong>Help &amp; Support</strong>
<a href="{{ route('home') }}#how">How to Order</a><a href="{{ route('shipping') }}">Delivery Information</a>
<a href="{{ route('contact.index') }}">Contact Us</a><a href="{{ route('privacy') }}">Privacy Policy</a><a href="{{ route('terms') }}">Terms &amp; Conditions</a>
<a href="{{ route('terms') }}#refunds">Cancellation and Refund Policy</a></div>
<div class="nb-footer-contact">
    <strong>Contact Us</strong>
    <span><i data-lucide="map-pin" aria-hidden="true"></i>{{ $site['address'] }}</span>
    <a href="tel:+{{ config('services.whatsapp.enquiry_number') }}">
        <i data-lucide="phone" aria-hidden="true"></i>+{{ config('services.whatsapp.enquiry_number') }}
    </a>
    @if($site['email'])
        <a href="mailto:{{ $site['email'] }}">
            <i data-lucide="mail" aria-hidden="true"></i>{{ $site['email'] }}
        </a>
    @endif
</div>
</div>
<p class="nb-wrap">© {{ now()->year }} Nature Bloom Flower Nursery. All rights reserved.</p>
</footer>
