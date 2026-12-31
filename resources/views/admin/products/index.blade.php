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
            Manage nursery products and pricing.
        </p>

    </div>


    <a
        href="{{ route('admin.products.create') }}"
        class="btn btn-primary">

        <i data-lucide="plus"></i>

        Add Product

    </a>

</div>


<x-admin.catalog-filters :action="route('admin.products.index')" search="Name, SKU or slug">
    <select name="category_id" aria-label="Category" class="admin-filter-select">
        <option value="">All categories</option>
        @foreach($categories as $id => $name)
            <option value="{{ $id }}" @selected(request('category_id') === (string) $id)>{{ $name }}</option>
        @endforeach
    </select>
    @unless(config('services.quote_only'))
        <select name="stock" aria-label="Stock" class="admin-filter-select">
            <option value="">All stock levels</option>
            @foreach(['in' => 'In stock', 'low' => 'Low stock (1–5)', 'out' => 'Out of stock', 'untracked' => 'Not tracked'] as $value => $label)
                <option value="{{ $value }}" @selected(request('stock') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    @endunless
</x-admin.catalog-filters>

<div class="admin-card">

    <div class="admin-table-wrap">

        <table class="admin-table admin-catalog-table">

            <thead>

                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    @unless(config('services.quote_only'))
                        <th>Stock</th>
                    @endunless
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
                        {{ $product->category?->pathLabel() ?? '—' }}
                    </td>


                    <td>

                        @if((float) $product->current_price === 0.0)

                        <span>Price on request</span>

                        @elseif($product->sale_price)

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


                    @unless(config('services.quote_only'))
                        <td data-label="Stock">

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
                    @endunless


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
                                aria-label="View {{ $product->name }}"
                                class="admin-action-button">

                                <i data-lucide="eye"></i>

                            </a>


                            <a
                                href="{{ route('admin.products.edit', $product) }}"
                                aria-label="Edit {{ $product->name }}"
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
                                    aria-label="Delete {{ $product->name }}"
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
                        colspan="{{ config('services.quote_only') ? 6 : 7 }}"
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