@props([
'product'
])

<article class="product-card">

    <a
        href="{{ route('products.show', $product) }}"
        class="product-image">

        @if($product->new_arrival)

        <span class="product-badge">
            New
        </span>

        @endif


        @if($product->primaryImage)

        <img
            src="{{ asset('storage/' . $product->primaryImage->image) }}"
            alt="{{ $product->name }}"
            loading="lazy">

        @else

        <div class="image-placeholder">

            <i data-lucide="leaf"></i>

        </div>

        @endif

    </a>


    <button
        type="button"
        class="wishlist-button"
        aria-label="Add {{ $product->name }} to wishlist">

        <i data-lucide="heart"></i>

    </button>


    <div class="product-info">

        @if($product->category)

        <a
            href="{{ route('shop.category', $product->category) }}"
            class="product-category">

            {{ $product->category->name }}

        </a>

        @endif


        <h3>

            <a href="{{ route('products.show', $product) }}">

                {{ $product->name }}

            </a>

        </h3>


        <div class="product-bottom">

            @if($product->sale_price)

            <strong>
                ₹{{ number_format((float) $product->sale_price) }}
            </strong>

            <span class="old-price">
                ₹{{ number_format((float) $product->price) }}
            </span>

            @else

            <strong>
                ₹{{ number_format((float) $product->price) }}
            </strong>

            @endif

        </div>


        <a
            href="{{ route('products.show', $product) }}"
            class="btn btn-primary add-cart-button">

            View Product

        </a>

    </div>

</article>
