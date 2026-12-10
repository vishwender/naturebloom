@extends('admin.layout')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')


<div class="admin-page-header">

    <div>

        <h2>
            Orders
        </h2>

        <p>
            Manage customer orders and fulfilment.
        </p>

    </div>

</div>


<form
    method="GET"
    class="admin-order-filters">

    <div class="admin-search-bar order-search">

        <div>

            <i data-lucide="search"></i>

            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Order number, customer, phone...">

        </div>

    </div>


    <select
        name="status"
        class="admin-filter-select"
        onchange="this.form.submit()">

        <option value="">
            All Statuses
        </option>

        @foreach([
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'payment_pending' => 'Awaiting Payment',
        ] as $value => $label)

        <option
            value="{{ $value }}"
            @selected(
            request('status')===$value
            )>

            {{ $label }}

        </option>

        @endforeach

    </select>


    <button
        type="submit"
        class="btn btn-primary">

        Search

    </button>


    @if(request('q') || request('status'))

    <a
        href="{{ route('admin.orders.index') }}"
        class="btn btn-light">

        Clear

    </a>

    @endif

</form>


<div class="admin-card">

    <div class="admin-table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

            </thead>


            <tbody>

                @forelse($orders as $order)

                <tr>

                    <td>

                        <strong>
                            {{ $order->order_number }}
                        </strong>

                    </td>


                    <td>

                        <strong>
                            {{ $order->customer_name }}
                        </strong>

                        <small class="admin-table-secondary">
                            {{ $order->phone }}
                        </small>

                    </td>


                    <td>
                        {{ $order->items_count }}
                    </td>


                    <td>

                        <strong>
                            ₹{{ number_format(
                                (float) $order->total
                            ) }}
                        </strong>

                    </td>


                    <td>

                        <span class="
                            admin-badge
                            {{ $order->payment_status === 'paid'
                                ? 'success'
                                : 'neutral'
                            }}
                        ">

                            {{ ucfirst(
                                $order->payment_status
                            ) }}

                        </span>

                        <small class="admin-table-secondary">

                            {{ strtoupper(
                                $order->payment_method
                            ) }}

                        </small>

                    </td>


                    <td>

                        <span class="
                            order-status-badge
                            status-{{ $order->status }}
                        ">

                            {{ ucwords(
                                str_replace(
                                    '_',
                                    ' ',
                                    $order->status
                                )
                            ) }}

                        </span>

                    </td>


                    <td>

                        {{ $order->created_at
                            ->format('d M Y')
                        }}

                        <small class="admin-table-secondary">

                            {{ $order->created_at
                                ->format('h:i A')
                            }}

                        </small>

                    </td>


                    <td>

                        <a
                            href="{{ route(
                                'admin.orders.show',
                                $order
                            ) }}"
                            class="admin-action-button">

                            <i data-lucide="eye"></i>

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="8"
                        class="admin-empty-table">

                        No orders found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="admin-pagination">

        {{ $orders->links('components.store.pagination') }}

    </div>

</div>


@endsection