@extends('layouts.store')


@section(
'title',
'Checkout | Nature Bloom Flower Nursery'
)


@section('content')

<section class="checkout-page">

    <div class="container">

        @guest
            <p>Have an account? <a class="section-link" href="{{ route('login') }}">Sign in</a> to use your saved address, or continue as a guest.</p>
        @endguest
        <div class="checkout-heading">

            <p class="section-eyebrow">
                Secure Checkout
            </p>

            <h1>
                Complete Your Order
            </h1>

        </div>


        @if($errors->any())

        <div class="cart-error">

            {{ $errors->first() }}

        </div>

        @endif


        <form
            method="POST"
            action="{{ route('checkout.store') }}"
            class="checkout-layout">

            @csrf


            <div class="checkout-details">


                {{-- =====================================================
                    CONTACT
                ====================================================== --}}

                <div class="checkout-card">

                    <div class="checkout-card-heading">

                        <span>
                            1
                        </span>

                        <div>

                            <h2>
                                Contact Information
                            </h2>

                            <p>
                                We'll use these details for your order.
                            </p>

                        </div>

                    </div>


                    <div class="checkout-form-two">

                        <div class="checkout-field">

                            <label>
                                Full Name *
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name', auth()->user()?->name) }}"
                                required>

                            @error('customer_name')

                            <small>
                                {{ $message }}
                            </small>

                            @enderror

                        </div>


                        <div class="checkout-field">

                            <label>
                                Mobile Number *
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                value="{{ old('phone', auth()->user()?->delivery_address['phone'] ?? '') }}"
                                required>

                        </div>

                    </div>


                    <div class="checkout-field">

                        <label>
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', auth()->user()?->email) }}"
                            placeholder="Optional">

                    </div>

                </div>



                {{-- =====================================================
                    DELIVERY ADDRESS
                ====================================================== --}}

                <div class="checkout-card">

                    <div class="checkout-card-heading">

                        <span>
                            2
                        </span>

                        <div>

                            <h2>
                                Delivery Address
                            </h2>

                            <p>
                                Where should we deliver your plants?
                            </p>

                        </div>

                    </div>


                    <div class="checkout-field">

                        <label>
                            Address *
                        </label>

                        <textarea
                            name="address_line1"
                            rows="3"
                            required>{{ old('address_line1', auth()->user()?->delivery_address['address_line1'] ?? '') }}</textarea>

                    </div>


                    <div class="checkout-field">

                        <label>
                            Apartment / Landmark
                        </label>

                        <input
                            type="text"
                            name="address_line2"
                            value="{{ old('address_line2', auth()->user()?->delivery_address['address_line2'] ?? '') }}">

                    </div>


                    <div class="checkout-form-three">

                        <div class="checkout-field">

                            <label>
                                City *
                            </label>

                            <input
                                type="text"
                                name="city"
                                value="{{ old('city', auth()->user()?->delivery_address['city'] ?? '') }}"
                                required>

                        </div>


                        <div class="checkout-field">

                            <label>
                                State *
                            </label>

                            <input
                                type="text"
                                name="state"
                                value="{{ old(
                                    'state',
                                    auth()->user()?->delivery_address['state'] ?? 'Himachal Pradesh'
                                ) }}"
                                required>

                        </div>


                        <div class="checkout-field">

                            <label>
                                PIN Code *
                            </label>

                            <input
                                type="text"
                                name="postal_code"
                                value="{{ old('postal_code', auth()->user()?->delivery_address['postal_code'] ?? '') }}"
                                required>

                        </div>

                    </div>


                    <div class="checkout-field">

                        <label>
                            Order Note
                        </label>

                        <textarea
                            name="customer_note"
                            rows="3"
                            placeholder="Any delivery instructions?">{{ old('customer_note') }}</textarea>

                    </div>

                </div>



                {{-- =====================================================
                    PAYMENT
                ====================================================== --}}

                <div class="checkout-card">

                    <div class="checkout-card-heading">

                        <span>
                            3
                        </span>

                        <div>

                            <h2>
                                Payment
                            </h2>

                            <p>
                                Choose how you'd like to pay.
                            </p>

                        </div>

                    </div>


                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment_method"
                            value="cod"
                            checked>

                        <div class="payment-option-icon">

                            <i data-lucide="banknote"></i>

                        </div>


                        <div>

                            <strong>
                                Cash on Delivery
                            </strong>

                            <span>
                                Pay when your order arrives.
                            </span>

                        </div>

                    </label>

                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment_method"
                            value="razorpay"
                            @checked(
                            old('payment_method')==='razorpay'
                            )>

                        <div class="payment-option-icon">

                            <i data-lucide="credit-card"></i>

                        </div>

                        <div>

                            <strong>
                                Pay Online
                            </strong>

                            <span>
                                UPI, cards and other available
                                methods via Razorpay.
                            </span>

                        </div>

                    </label>

                </div>

            </div>



            {{-- =====================================================
                ORDER SUMMARY
            ====================================================== --}}

            <aside class="checkout-summary">

                <h2>
                    Your Order
                </h2>


                <div class="checkout-products">

                    @foreach($cart as $item)

                    <div class="checkout-product">

                        <div class="checkout-product-image">

                            @if($item['image'])

                            <img
                                src="{{ asset(
                                            'storage/'
                                            . $item['image']
                                        ) }}"
                                alt="{{ $item['name'] }}">

                            @else

                            <div class="image-placeholder">
                                <i data-lucide="leaf"></i>
                            </div>

                            @endif


                            <span>
                                {{ $item['quantity'] }}
                            </span>

                        </div>


                        <div class="checkout-product-name">

                            <strong>
                                {{ $item['name'] }}
                            </strong>

                            @if($item['variant_name'])

                            <small>
                                {{ $item['variant_name'] }}
                            </small>

                            @endif

                        </div>


                        <strong>

                            ₹{{ number_format(
                                    $item['price']
                                    * $item['quantity']
                                ) }}

                        </strong>

                    </div>

                    @endforeach

                </div>


                <div class="checkout-totals">

                    <div>

                        <span>
                            Subtotal
                        </span>

                        <strong>
                            ₹{{ number_format($subtotal) }}
                        </strong>

                    </div>


                    <div>

                        <span>
                            Delivery
                        </span>

                        <strong>

                            @if($deliveryCharge > 0)

                            ₹{{ number_format(
                                    $deliveryCharge
                                ) }}

                            @else

                            Free

                            @endif

                        </strong>

                    </div>


                    <div class="checkout-total">

                        <span>
                            Total
                        </span>

                        <strong>
                            ₹{{ number_format($total) }}
                        </strong>

                    </div>

                </div>


                <button
                    type="submit"
                    class="btn btn-primary place-order-button">

                    <i data-lucide="lock"></i>

                    Place Order

                </button>


                <p class="checkout-safe-note">

                    <i data-lucide="shield-check"></i>

                    Your order information is securely processed.

                </p>

            </aside>

        </form>

    </div>

</section>

@endsection