@extends('admin.layout')

@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@section('content')


<div class="admin-page-header">

    <div>

        <h2>
            {{ $order->order_number }}
        </h2>

        <p>
            Placed
            {{ $order->created_at->format(
                'd M Y, h:i A'
            ) }}
        </p>

    </div>


    <a
        href="{{ route('admin.orders.index') }}"
        class="btn btn-light">

        Back to Orders

    </a>

</div>



<div class="admin-order-layout">

    <div>


        {{-- ORDER ITEMS --}}

        <div class="admin-card">

            <div class="admin-card-heading">

                <div>

                    <h3>
                        Order Items
                    </h3>

                    <p>
                        {{ $order->items->sum('quantity') }}
                        total item(s)
                    </p>

                </div>

            </div>


            <div class="admin-order-items">

                @foreach($order->items as $item)

                <div class="admin-order-item">

                    <div>

                        <strong>
                            {{ $item->product_name }}
                        </strong>


                        @if($item->variant_name)

                        <small>
                            {{ $item->variant_name }}
                        </small>

                        @endif

                    </div>


                    <span>

                        {{ $item->quantity }}
                        ×
                        ₹{{ number_format(
                                (float) $item->price
                            ) }}

                    </span>


                    <strong>

                        ₹{{ number_format(
                                (float) $item->total
                            ) }}

                    </strong>

                </div>

                @endforeach

            </div>


            <div class="admin-order-totals">

                <div>

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        ₹{{ number_format(
                            (float) $order->subtotal
                        ) }}
                    </strong>

                </div>


                <div>

                    <span>
                        Delivery
                    </span>

                    <strong>

                        @if($order->delivery_charge > 0)

                        ₹{{ number_format(
                                (float)
                                $order->delivery_charge
                            ) }}

                        @else

                        Free

                        @endif

                    </strong>

                </div>


                @if($order->discount > 0)

                <div>

                    <span>
                        Discount
                    </span>

                    <strong>

                        -₹{{ number_format(
                                (float)
                                $order->discount
                            ) }}

                    </strong>

                </div>

                @endif


                <div class="admin-order-grand-total">

                    <span>
                        Total
                    </span>

                    <strong>
                        ₹{{ number_format(
                            (float) $order->total
                        ) }}
                    </strong>

                </div>

            </div>

        </div>



        {{-- CUSTOMER --}}

        <div class="admin-card admin-card-spacing">

            <h3>
                Customer
            </h3>


            <div class="admin-detail-grid">

                <div>

                    <small>
                        Name
                    </small>

                    <strong>
                        {{ $order->customer_name }}
                    </strong>

                </div>


                <div>

                    <small>
                        Phone
                    </small>

                    <a href="tel:{{ $order->phone }}">
                        {{ $order->phone }}
                    </a>

                </div>


                <div>

                    <small>
                        Email
                    </small>

                    <span>
                        {{ $order->email ?: '—' }}
                    </span>

                </div>

            </div>

        </div>



        {{-- DELIVERY --}}

        <div class="admin-card admin-card-spacing">

            <h3>
                Delivery Address
            </h3>


            <p class="admin-address">

                {{ $order->address_line1 }}

                @if($order->address_line2)

                <br>
                {{ $order->address_line2 }}

                @endif

                <br>

                {{ $order->city }},
                {{ $order->state }}

                <br>

                {{ $order->postal_code }}

            </p>


            @if($order->customer_note)

            <div class="admin-order-note">

                <strong>
                    Customer Note
                </strong>

                <p>
                    {{ $order->customer_note }}
                </p>

            </div>

            @endif

        </div>

    </div>



    {{-- RIGHT SIDE --}}

    <aside>


        <div class="admin-card">

            <h3>
                Order Status
            </h3>


            <form
                method="POST"
                action="{{ route(
                    'admin.orders.status',
                    $order
                ) }}">

                @csrf
                @method('PATCH')


                <div class="admin-field">

                    <select name="status">

                        @foreach([
                        'payment_pending' => 'Awaiting Payment',
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'processing' => 'Processing',
                        'out_for_delivery' => 'Out for Delivery',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                        ] as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(
                            $order->status
                            === $value
                            )>

                            {{ $label }}

                        </option>

                        @endforeach

                    </select>

                </div>


                <button
                    type="submit"
                    class="btn btn-primary admin-full-button">

                    Update Status

                </button>

            </form>

        </div>



        <div class="admin-card admin-card-spacing">

            <h3>
                Payment
            </h3>


            <div class="payment-detail-row">

                <span>
                    Method
                </span>

                <strong>
                    {{ strtoupper(
                        $order->payment_method
                    ) }}
                </strong>

            </div>


            <form
                method="POST"
                action="{{ route(
                    'admin.orders.payment-status',
                    $order
                ) }}">

                @csrf
                @method('PATCH')


                <div class="admin-field">

                    <label>
                        Payment Status
                    </label>

                    <select name="payment_status">

                        @foreach([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                        ] as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(
                            $order->payment_status
                            === $value
                            )>

                            {{ $label }}

                        </option>

                        @endforeach

                    </select>

                </div>


                <button
                    type="submit"
                    class="btn btn-light admin-full-button">

                    Update Payment

                </button>

            </form>

        </div>

    </aside>

</div>


@endsection