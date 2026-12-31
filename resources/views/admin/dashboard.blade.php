@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="admin-dashboard">
        <div class="dashboard-toolbar">
            <div>
                <h2>Store overview</h2>
                <span>{{ now('Asia/Kolkata')->format('l, j F Y') }}</span>
            </div>
            <div class="dashboard-actions">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-light">
                    <i data-lucide="folder-plus" aria-hidden="true"></i> Add Category
                </a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i data-lucide="plus" aria-hidden="true"></i> Add Product
                </a>
            </div>
        </div>

        <section class="dashboard-metrics" aria-label="Order counts">
            @foreach ([
                ['shopping-bag', 'Total Orders', $ordersCount, 'orders'],
                ['clock', 'Pending Orders', $pendingOrdersCount, 'pending'],
            ] as [$icon, $label, $value, $tone])
                <div class="dashboard-metric metric-{{ $tone }}">
                    <span class="dashboard-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span>
                    {{ $label }}
                    <strong>{{ $value }}</strong>
                </div>
            @endforeach
        </section>

        <div class="dashboard-panels">
            <section class="dashboard-panel">
                <header>
                    <h2>Recent orders</h2>
                    <a href="{{ route('admin.orders.index') }}">View all <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </header>
                @forelse ($recentOrders as $order)
                    <a class="dashboard-order" href="{{ route('admin.orders.show', $order) }}">
                        <span>{{ $order->customer_name }}
                            <small>{{ $order->order_number }} · {{ $order->created_at->timezone('Asia/Kolkata')->format('j M Y') }}</small>
                        </span>
                        <span class="order-status-badge status-{{ $order->status }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    </a>
                @empty
                    <div class="dashboard-empty">
                        <i data-lucide="shopping-bag" aria-hidden="true"></i>
                        No orders yet
                        <a href="{{ route('admin.orders.create') }}">Create an order</a>
                    </div>
                @endforelse
            </section>

            <section class="dashboard-panel">
                <header><h2>Catalog</h2></header>
                @foreach ([
                    ['package', 'Products', $productsCount, route('admin.products.index')],
                    ['circle-check', 'Active Products', $activeProductsCount, route('admin.products.index', ['status' => '1'])],
                    ['folder-tree', 'Categories', $categoriesCount, route('admin.categories.index')],
                ] as [$icon, $label, $value, $url])
                    <a class="dashboard-catalog" href="{{ $url }}">
                        <span class="dashboard-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span>
                        {{ $label }}
                        <strong>{{ $value }}</strong>
                    </a>
                @endforeach
                @unless(config('services.quote_only'))
                    <div class="dashboard-stock">
                        <strong><i data-lucide="triangle-alert" aria-hidden="true"></i> Low or out of stock ({{ $lowStockCount }})</strong>
                        <a href="{{ route('admin.products.index', ['stock' => 'low']) }}">Low stock</a>
                        <a href="{{ route('admin.products.index', ['stock' => 'out']) }}">Out of stock</a>
                    </div>
                @endunless
            </section>
        </div>
    </div>
@endsection
