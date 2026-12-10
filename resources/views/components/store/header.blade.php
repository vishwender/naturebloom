@php

$cartCount = collect(
session('cart', [])
)->sum('quantity');

@endphp
<div class="announcement-bar">

    <div class="container announcement-inner">

        <span>
            Free local delivery on orders of ₹999 or more
        </span>

        <span>
            Healthy plants guaranteed
        </span>

    </div>

</div>


<header class="site-header">

    <div class="container header-inner">

        <a
            href="{{ route('home') }}"
            class="brand">

            <img class="brand-icon" src="{{ asset('nature-bloom-logo.jpg') }}" alt="" width="42" height="42">

            <span>

                <strong>
                    Nature Bloom
                </strong>

                <small>
                    FLOWER NURSERY
                </small>

            </span>

        </a>


        <nav class="desktop-nav" aria-label="Main navigation">

            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                Home
            </a>

            <a href="{{ route('shop.index') }}" @if(request()->routeIs('shop.*')) aria-current="page" @endif>
                Shop
            </a>

            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>
                About
            </a>

            <a href="{{ route('contact.index') }}" @if(request()->routeIs('contact.*')) aria-current="page" @endif>
                Contact
            </a>

        </nav>


        <div class="header-actions">
            <a href="{{ auth()->check() ? route('account.index') : route('login') }}" class="header-icon" aria-label="{{ auth()->check() ? 'My account' : 'Sign in' }}"><i data-lucide="user"></i></a>

            <a href="{{ route('shop.index') }}" class="header-icon" aria-label="Search products">

                <i data-lucide="search"></i>

            </a>

            <a
                href="{{ route('cart.index') }}"
                class="header-icon cart-button"
                aria-label="Shopping cart">

                <i data-lucide="shopping-bag"></i>


                @if($cartCount > 0)

                <span class="cart-count">

                    {{ $cartCount > 99
                ? '99+'
                : $cartCount
            }}

                </span>

                @endif

            </a>


            <button
                class="header-icon mobile-menu-button"
                type="button"
                aria-label="Menu" aria-expanded="false" aria-controls="mobile-navigation">

                <i data-lucide="menu"></i>

            </button>

        </div>

    </div>


    <nav class="mobile-nav" id="mobile-navigation" aria-label="Mobile navigation">

        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
            Home
        </a>

        <a href="{{ route('shop.index') }}" @if(request()->routeIs('shop.*')) aria-current="page" @endif>
            Shop
        </a>

        <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>
            About
        </a>

        <a href="{{ route('contact.index') }}" @if(request()->routeIs('contact.*')) aria-current="page" @endif>
            Contact
        </a>

    </nav>

</header>
