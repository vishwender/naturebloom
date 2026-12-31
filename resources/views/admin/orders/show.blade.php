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
            {{ $order->created_at->timezone('Asia/Kolkata')->format(
                'd M Y, h:i A'
            ) }} IST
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
                                (float) $item->price, 2
                            ) }}

                    </span>


                    <strong>

                        ₹{{ number_format(
                                (float) $item->total, 2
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
                            (float) $order->subtotal, 2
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
                                $order->delivery_charge, 2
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
                                $order->discount, 2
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
                            (float) $order->total, 2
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
        <strong>{{ ucfirst($order->source) }} · {{ ucfirst($order->delivery_method) }}</strong>
        @php($digits=preg_replace('/\D/','',$order->phone))
        <p><a class="btn btn-primary" target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ strlen($digits)===10?'91'.$digits:$digits }}?text={{ rawurlencode('Hello from Nature Bloom about order '.$order->order_number) }}">Contact on WhatsApp</a>
        <button type="button" onclick="window.print()">Print summary</button></p>
        <form class="nb-fields" method="post" action="{{ route('admin.orders.update',$order) }}">@csrf @method('PATCH')
        @foreach(['customer_name'=>'Customer','phone'=>'Phone','address_line1'=>'Address','customer_note'=>'Notes','delivery_charge'=>'Delivery charge (₹)'] as $key=>$label)
        <label>{{ $label }}<input name="{{ $key }}" value="{{ old($key,$order->$key) }}"></label>
        @endforeach
        <button class="btn btn-primary">Save details</button></form>
        <h3>Order history</h3><p>Current status · {{ ucwords(str_replace('_',' ',$order->status)) }} · Payment {{ $order->payment_status }}</p>
        @foreach($history as $event)<p>{{ \Illuminate\Support\Carbon::parse($event->created_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST · {{ str_replace('_',' ',$event->event) }}</p>@endforeach
        </div>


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
                        'awaiting_confirmation'=>'Awaiting Confirmation','ready_for_pickup'=>'Ready for Pickup','confirmed'=>'Confirmed',
                        'processing' => 'Preparing Order',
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