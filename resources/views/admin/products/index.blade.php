@extends('admin.layout')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

<div class="admin-page-header">

    <div>

        <h2>
            Products
        </h2>

        <p>
            Manage nursery products, stock and pricing.
        </p>

    </div>


    <a
        href="{{ route('admin.products.create') }}"
        class="btn btn-primary">

        <i data-lucide="plus"></i>

        Add Product

    </a>

</div>


<form
    method="GET"
    class="admin-search-bar">

    <div>

        <i data-lucide="search"></i>

        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Search products...">

    </div>


    <button
        type="submit"
        class="btn btn-primary">

        Search

    </button>


    @if(request('q'))

    <a
        href="{{ route('admin.products.index') }}"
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
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Flags</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody>

                @forelse($products as $product)

                <tr>

                    <td>

                        <div class="admin-product-info">

                            <div class="admin-product-thumb">

                                @if($product->primaryImage)

                                <img
                                    src="{{ asset(
                                            'storage/' .
                                            $product->primaryImage->image
                                        ) }}"
                                    alt="{{ $product->name }}">

                                @else

                                <i data-lucide="leaf"></i>

                                @endif

                            </div>


                            <div>

                                <strong>
                                    {{ $product->name }}
                                </strong>

                                <small>
                                    {{ $product->sku ?: $product->slug }}
                                </small>

                            </div>

                        </div>

                    </td>


                    <td>
                        {{ $product->category?->name ?? '—' }}
                    </td>


                    <td>

                        @if($product->sale_price)

                        <strong>
                            ₹{{ number_format(
                                    (float)
                                    $product->sale_price
                                ) }}
                        </strong>

                        <small class="admin-old-price">
                            ₹{{ number_format(
                                    (float)
                                    $product->price
                                ) }}
                        </small>

                        @else

                        <strong>
                            ₹{{ number_format(
                                    (float)
                                    $product->price
                                ) }}
                        </strong>

                        @endif

                    </td>


                    <td>

                        @if($product->manage_stock)

                        @if($product->stock_quantity <= 5)

                            <span class="admin-badge warning">
                            {{ $product->stock_quantity }}
                            </span>

                            @else

                            {{ $product->stock_quantity }}

                            @endif

                            @else

                            <span class="admin-badge neutral">
                                Not tracked
                            </span>

                            @endif

                    </td>


                    <td>

                        <div class="admin-product-flags">

                            @if($product->featured)

                            <span class="admin-badge success">
                                Featured
                            </span>

                            @endif


                            @if($product->best_seller)

                            <span class="admin-badge">
                                Best Seller
                            </span>

                            @endif


                            @if($product->new_arrival)

                            <span class="admin-badge">
                                New
                            </span>

                            @endif

                        </div>

                    </td>


                    <td>

                        @if($product->status)

                        <span class="admin-badge success">
                            Active
                        </span>

                        @else

                        <span class="admin-badge danger">
                            Inactive
                        </span>

                        @endif

                    </td>


                    <td>

                        <div class="admin-table-actions">

                            <a
                                href="{{ route('products.show', $product) }}"
                                target="_blank"
                                class="admin-action-button">

                                <i data-lucide="eye"></i>

                            </a>


                            <a
                                href="{{ route('admin.products.edit', $product) }}"
                                class="admin-action-button">

                                <i data-lucide="pencil"></i>

                            </a>


                            <form
                                method="POST"
                                action="{{ route('admin.products.destroy', $product) }}"
                                onsubmit="return confirm('Delete this product?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="admin-action-button danger">

                                    <i data-lucide="trash-2"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="7"
                        class="admin-empty-table">

                        No products found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="admin-pagination">

        {{ $products->links('components.store.pagination') }}

    </div>

</div>

@endsection