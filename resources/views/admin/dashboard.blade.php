@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="admin-dashboard">
        <section class="admin-dashboard-section" aria-labelledby="dashboard-orders">
            <h2 id="dashboard-orders">Orders</h2>

            <div class="admin-stat-grid admin-order-stats">
                @foreach ([
                    ['shopping-cart', 'Total Orders', $ordersCount],
                    ['clock', 'Pending Orders', $pendingOrdersCount],
                    ['indian-rupee', 'Order Value', '₹'.number_format($totalRevenue)],
                ] as [$icon, $label, $value])
                    <div class="admin-stat-card">
                        <span class="admin-stat-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span>
                        <div>
                            <span class="admin-stat-label">{{ $label }}</span>
                            <strong>{{ $value }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="admin-dashboard-section" aria-labelledby="dashboard-catalog">
            <h2 id="dashboard-catalog">Catalog</h2>

            <div class="admin-stat-grid">
                @foreach ([
                    ['package', 'Products', $productsCount],
                    ['circle-check', 'Active Products', $activeProductsCount],
                    ['folder-tree', 'Categories', $categoriesCount],
                    ['triangle-alert', 'Low Stock', $lowStockCount],
                ] as [$icon, $label, $value])
                    <div class="admin-stat-card">
                        <span class="admin-stat-icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></span>
                        <div>
                            <span class="admin-stat-label">{{ $label }}</span>
                            <strong>{{ $value }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="admin-actions-card" aria-labelledby="dashboard-actions">
            <h2 id="dashboard-actions">Quick Actions</h2>
            <div>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i data-lucide="plus" aria-hidden="true"></i>
                    Add Product
                </a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-light">
                    <i data-lucide="folder-plus" aria-hidden="true"></i>
                    Add Category
                </a>
            </div>
        </section>
    </div>
@endsection
