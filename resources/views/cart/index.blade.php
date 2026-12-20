@extends('layouts.store')

@section(
'title',
'Shopping Cart | Nature Bloom Flower Nursery'
)

@section('content')


<section class="cart-page">
    @if(session('last_whatsapp_order'))
        <p class="container"><a class="section-link" href="{{ route('checkout.success',session('last_whatsapp_order')) }}">Review your last order or reopen WhatsApp</a></p>
    @endif

    <div class="container">

        <div class="cart-page-header">

            <p class="section-eyebrow">
                Your Basket
            </p>

            <h1>
                Shopping Cart
            </h1>

        </div>


        @if(session('success'))

        <div class="cart-success">
            {{ session('success') }}
        </div>

        @endif


        @if($errors->any())

        <div class="cart-error">
            {{ $errors->first() }}
        </div>

        @endif


        @if(count($cart))

        <div class="cart-layout">


            <div class="cart-items">

                @foreach($cart as $key => $item)

                <article class="cart-item">

                    <a
                        href="{{ route(
                                    'products.show',
                                    $item['slug']
                                ) }}"
                        class="cart-item-image">

                        @if($item['image'])

                        <img
                            src="{{ asset(
                                            'storage/' .
                                            $item['image']
                                        ) }}"
                            alt="{{ $item['name'] }}">

                        @else

                        <x-store.plant-illustration  :slug="$item['slug']" :name="$item['name']"/>

                        @endif

                    </a>


                    <div class="cart-item-content">

                        <div>

                            <a
                                href="{{ route(
                                            'products.show',
                                            $item['slug']
                                        ) }}">

                                <h3>
                                    {{ $item['name'] }}
                                </h3>

                            </a>


                            @if($item['variant_name'])

                            <p class="cart-variant">

                                {{ $item['variant_name'] }}

                            </p>

                            @endif


                            <strong class="cart-item-price">

                                {{ $item['price'] === null ? 'Price on request' : '₹'.number_format($item['price'], 2) }}
                            </strong>

                        </div>


                        <div class="cart-item-controls">


                            <form
                                method="POST"
                                action="{{ route(
                                            'cart.update',
                                            $key
                                        ) }}"
                                class="cart-quantity-form">

                                @csrf
                                @method('PATCH')


                                <div class="quantity-selector">
                                    <button type="button" class="quantity-minus"
                                        aria-label="Decrease quantity for {{ $item['name'] }}">−</button>
                                    <input
                                        class="quantity-input"
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        max="99"
                                        aria-label="Quantity for {{ $item['name'] }}"
                                        value="{{ $item['quantity'] }}">
                                    <button type="button" class="quantity-plus"
                                        aria-label="Increase quantity for {{ $item['name'] }}">+</button>
                                </div>


                                <button
                                    type="submit">

                                    Update

                                </button>

                            </form>


                            <form
                                method="POST"
                                action="{{ route(
                                            'cart.destroy',
                                            $key
                                        ) }}">

                                @csrf
                                @method('DELETE')


                                <button
                                    type="submit"
                                    class="cart-remove">

                                    <i data-lucide="trash-2"></i>

                                    Remove

                                </button>

                            </form>

                        </div>

                    </div>


                    @if($item['price'] !== null)
                        <strong class="cart-line-total">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                    @endif

                </article>

                @endforeach

            </div>



            <aside class="cart-summary">
                <h2>Cart Summary</h2>
                <div class="cart-summary-row">
                    <span>Items</span>
                    <strong>{{ collect($cart)->sum('quantity') }}</strong>
                </div>
                <div class="cart-summary-total">
                    <span>Subtotal</span>
                    <strong>{{ $subtotal === null ? 'On request' : '₹'.number_format($subtotal, 2) }}</strong>
                </div>
                <a class="section-link" href="{{ route('shipping') }}">Local delivery rates</a>
                @foreach(config('services.delivery_zones') as $zone)
                <p>{{ $zone['label'] }} — ₹{{ number_format($zone['charge']) }}</p>
                @endforeach
                <p>Nursery pickup is free.</p>
                <p>Unit prices may vary by quantity. Send your cart to the nursery for a quote and availability confirmation.</p>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary cart-checkout-button">
                    Send Cart on WhatsApp
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                </a>
                @if($subtotal !== null)
                    <a href="{{ route('checkout.index') }}" class="continue-shopping">Proceed to Checkout</a>
                @endif

                <a
                    href="{{ route('shop.index') }}"
                    class="continue-shopping">

                    ← Continue Shopping

                </a>

            </aside>

        </div>

        @else

        <div class="empty-cart">

            <i data-lucide="shopping-bag"></i>

            <h2>
                Your cart is empty
            </h2>

            <p>
                Discover beautiful plants and gardening essentials
                from Nature Bloom.
            </p>

            <a
                href="{{ route('shop.index') }}"
                class="btn btn-primary">

                Start Shopping

            </a>

        </div>

        @endif

    </div>

</section>


@endsection
