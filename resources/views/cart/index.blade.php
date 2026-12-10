@extends('layouts.store')

@section(
'title',
'Shopping Cart | Nature Bloom Flower Nursery'
)

@section('content')


<section class="cart-page">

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

                        <div class="image-placeholder">

                            <i data-lucide="leaf"></i>

                        </div>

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

                                ₹{{ number_format(
                                            $item['price']
                                        ) }}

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


                                <input
                                    type="number"
                                    name="quantity"
                                    min="1"
                                    max="99"
                                    value="{{ $item['quantity'] }}">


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


                    <strong class="cart-line-total">

                        ₹{{ number_format(
                                    $item['price']
                                    * $item['quantity']
                                ) }}

                    </strong>

                </article>

                @endforeach

            </div>



            <aside class="cart-summary">

                <h2>
                    Order Summary
                </h2>


                <div class="cart-summary-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        ₹{{ number_format($subtotal) }}
                    </strong>

                </div>


                <div class="cart-summary-row">

                    <span>
                        Delivery
                    </span>

                    <span>
                        Calculated at checkout
                    </span>

                </div>


                <div class="cart-summary-total">

                    <span>
                        Total
                    </span>

                    <strong>
                        ₹{{ number_format($subtotal) }}
                    </strong>

                </div>


                <a href="{{ route('checkout.index') }}" class="btn btn-primary cart-checkout-button">

                    Proceed to Checkout

                    <i data-lucide="arrow-right"></i>

                </a>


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