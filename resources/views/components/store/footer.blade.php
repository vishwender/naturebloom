<footer class="site-footer">

    <div class="container footer-grid">

        <div>

            <div class="brand footer-brand">
                <img class="brand-icon" src="{{ asset('nature-bloom-logo.jpg') }}" alt="" width="42" height="42" loading="lazy">
                <span>
                    <strong>Nature Bloom</strong>
                    <small>Flower Nursery</small>
                </span>
            </div>

            <p>

                Plants for a happier home
                and a greener tomorrow.

            </p>

            <p class="footer-muted">
                A local, owner-operated nursery.
            </p>

            <div class="footer-social">
                <a href="https://www.facebook.com/profile.php?id=100064027390836" aria-label="Nature Bloom Flower Nursery on Facebook">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M14 21v-8h3l.5-3H14V8c0-1 .3-2 2-2h2V3h-3c-3 0-5 2-5 5v2H7v3h3v8z" />
                    </svg>
                </a>
                <a href="https://www.instagram.com/nature_bloom_flower_nursery/" aria-label="Nature Bloom Flower Nursery on Instagram">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                    </svg>
                </a>
                <a href="https://www.youtube.com/@naturebloom-fr1zf" aria-label="Nature Bloom Flower Nursery on YouTube">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="4" />
                        <path d="m10 9 5 3-5 3z" fill="currentColor" stroke="none" />
                    </svg>
                </a>
            </div>

        </div>


        <div>

            <h4>
                Quick Links
            </h4>

            <a href="{{ route('shop.index') }}">
                Shop
            </a>

            <a href="#">
                Plants
            </a>

            <a href="#">
                Pots & Planters
            </a>

            <a href="#">
                Services
            </a>

            <a href="{{ route('about') }}">
                About
            </a>

            <a href="{{ route('contact.index') }}">Contact</a>

        </div>


        <div>

            <h4>
                Contact
            </h4>

            <p>
                📞 +91 98765 43210
            </p>

            <p>
                ✉ hello@greenleafnursery.in
            </p>

            <p>
                🕒 9:00 AM – 7:00 PM
            </p>

        </div>


        <div>

            <h4>
                Visit Our Nursery
            </h4>

            <p>

                📍 Vill. Masrerh P.O. Mandal Teh. Dharamshala, Kangra, Himachal Pradesh 176001

            </p>

            <a
                href="{{ route('contact.index') }}#directions"
                class="footer-direction">

                Get Directions →

            </a>

        </div>

    </div>


    <div class="container footer-bottom">

        <span>
            © {{ date('Y') }} Nature Bloom Flower Nursery
        </span>

        <div>

            <a href="{{ route('privacy') }}">
                Privacy Policy
            </a>

            <a href="{{ route('terms') }}">
                Terms &amp; Conditions
            </a>

            <a href="{{ route('shipping') }}">
                Shipping
            </a>

        </div>

    </div>

</footer>
