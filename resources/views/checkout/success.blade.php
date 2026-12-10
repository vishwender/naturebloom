@extends('layouts.store')


@section(
'title',
'Order Confirmed | Nature Bloom Flower Nursery'
)


@section('content')

<section class="order-success-page">

    <div class="container">

        <div class="order-success-card">

            <div class="order-success-icon">

                <i data-lucide="circle-check-big"></i>

            </div>


            <p class="section-eyebrow">
                Order Received
            </p>


            <h1>
                Thank You!
            </h1>


            <p class="order-success-text">

                Your order has been placed successfully.

                We'll contact you if we need any
                additional delivery information.

            </p>


            <div class="order-number-box">

                <span>
                    Order Number
                </span>

                <strong>
                    {{ $order->order_number }}
                </strong>

            </div>


            <div class="success-order-details">

                <div>

                    <span>
                        Name
                    </span>

                    <strong>
                        {{ $order->customer_name }}
                    </strong>

                </div>


                <div>

                    <span>
                        Payment
                    </span>

                    <strong>
                        Cash on Delivery
                    </strong>

                </div>


                <div>

                    <span>
                        Total
                    </span>

                    <strong>
                        ₹{{ number_format(
                            (float)
                            $order->total
                        ) }}
                    </strong>

                </div>

            </div>


            <div class="success-order-items">

                @foreach($order->items as $item)

                <div>

                    <span>

                        {{ $item->quantity }}
                        ×
                        {{ $item->product_name }}

                        @if($item->variant_name)

                        <small>
                            ({{ $item->variant_name }})
                        </small>

                        @endif

                    </span>


                    <strong>

                        ₹{{ number_format(
                                (float)
                                $item->total
                            ) }}

                    </strong>

                </div>

                @endforeach

            </div>


            <div class="success-actions">

                <a
                    href="{{ route('shop.index') }}"
                    class="btn btn-primary">

                    Continue Shopping

                </a>


                <a
                    href="{{ route('home') }}"
                    class="btn btn-light">

                    Back Home

                </a>

            </div>

        </div>

    </div>

</section>


@endsection