@extends('layouts.store')


@section(
'title',
'Order Details | Nature Bloom Flower Nursery'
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

                @if($order->status==='awaiting_confirmation')
                    Awaiting confirmation. Send your order on WhatsApp so the nursery can confirm availability and charges.
                    <a class="nb-btn" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::order($order) }}">Open WhatsApp</a>
                @else
                    Order status · {{ ucfirst(str_replace('_',' ',$order->status)) }}
                @endif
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
                        {{ ['cod'=>'Cash on Delivery','whatsapp'=>'Arrange on WhatsApp','razorpay'=>'Razorpay'][$order->payment_method] ?? 'Manual' }}
                    </strong>

                </div>


                <div>

                    <span>
                        Total
                    </span>

                    <strong>
                        ₹{{ number_format(
                            (float)
                            $order->total, 2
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
                                $item->total, 2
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