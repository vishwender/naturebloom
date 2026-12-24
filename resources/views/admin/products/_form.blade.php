@php
$product = $product ?? null;

$existingVariants =
old(
'variants',
$product
? $product->variants
->map(fn ($variant) => [
'name' => $variant->name,
'price' => $variant->price,
'stock_quantity' => $variant->stock_quantity,
])
->toArray()
: []
);
@endphp


<div class="admin-form-layout">

    <div>


        {{-- =====================================================
    BASIC INFORMATION
===================================================== --}}

        <div class="admin-card">

            <h3>
                Product Information
            </h3>


            <div class="admin-form-two">

                <div class="admin-field">

                    <label>
                        Product Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $product?->name) }}"
                        required>

                    @error('name')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                    @enderror

                </div>


                <div class="admin-field">

                    <label>
                        Category *
                    </label>

                    <select
                        name="category_id"
                        required>

                        <option value="">
                            Select Category
                        </option>

                        @foreach($categories as $categoryId => $categoryLabel)

                        <option
                            value="{{ $categoryId }}"
                            @selected(
                            old( 'category_id' ,
                            $product?->category_id
                            ) == $categoryId
                            )>

                            {{ $categoryLabel }}

                        </option>

                        @endforeach

                    </select>

                </div>

            </div>


            <div class="admin-form-two">

                <div class="admin-field">

                    <label>
                        Slug
                    </label>

                    <input
                        type="text"
                        name="slug"
                        value="{{ old('slug', $product?->slug) }}"
                        placeholder="Automatically generated if blank">

                </div>


                <div class="admin-field">

                    <label>
                        SKU
                    </label>

                    <input
                        type="text"
                        name="sku"
                        value="{{ old('sku', $product?->sku) }}">

                </div>

            </div>


            <div class="admin-field">

                <label for="short-description">Short Description</label>

                <textarea
                    id="short-description"
                    name="short_description"
                    rows="3"
                    aria-describedby="description-limit"
                    @error('short_description') aria-invalid="true" @enderror>{{ old('short_description', $product?->short_description) }}</textarea>
                <small id="description-limit" data-limit="500">Use up to 500 characters. Put longer details in Full Description.</small>

            </div>


            <div class="admin-field">

                <label>
                    Full Description
                </label>

                <textarea
                    name="description"
                    rows="8">{{ old(
                'description',
                $product?->description
            ) }}</textarea>

            </div>

        </div>



        {{-- =====================================================
    PRICE + STOCK
===================================================== --}}

        <div class="admin-card admin-card-spacing">

            <h3>
                Pricing & Inventory
            </h3>


            <div class="admin-form-three">

                <div class="admin-field">

                    <label>
                        Price *
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="price"
                        value="{{ old('price', $product?->price) }}"
                        required>

                </div>


                <div class="admin-field">

                    <label>
                        Sale Price
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="sale_price"
                        value="{{ old(
                    'sale_price',
                    $product?->sale_price
                ) }}">

                </div>


                <div class="admin-field">

                    <label>
                        Stock Quantity
                    </label>

                    <input
                        type="number"
                        min="0"
                        name="stock_quantity"
                        value="{{ old(
                    'stock_quantity',
                    $product?->stock_quantity ?? 0
                ) }}">

                </div>

            </div>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="manage_stock"
                    value="1"
                    @checked(
                    old( 'manage_stock' ,
                    $product?->manage_stock ?? true
                )
                )>

                <span>
                    Track inventory
                </span>

            </label>

        </div>



        {{-- =====================================================
    PLANT CARE
===================================================== --}}

        <div class="admin-card admin-card-spacing">

            <h3>
                Plant Care Information
            </h3>


            <div class="admin-form-two">

                <div class="admin-field">

                    <label>
                        Plant Type
                    </label>

                    <input
                        type="text"
                        name="plant_type"
                        value="{{ old(
                    'plant_type',
                    $product?->plant_type
                ) }}"
                        placeholder="Indoor / Outdoor / Flowering">

                </div>


                <div class="admin-field">

                    <label>
                        Plant Height
                    </label>

                    <input
                        type="text"
                        name="plant_height"
                        value="{{ old(
                    'plant_height',
                    $product?->plant_height
                ) }}"
                        placeholder="Example: 2–3 ft">

                </div>

            </div>


            <div class="admin-form-three">

                <div class="admin-field">

                    <label>
                        Sunlight
                    </label>

                    <select name="sunlight">

                        <option value="">
                            Select
                        </option>

                        @foreach([
                        'Low Light',
                        'Indirect Light',
                        'Partial Sun',
                        'Full Sun'
                        ] as $option)

                        <option
                            value="{{ $option }}"
                            @selected(
                            old( 'sunlight' ,
                            $product?->sunlight
                            ) === $option
                            )>

                            {{ $option }}

                        </option>

                        @endforeach

                    </select>

                </div>


                <div class="admin-field">

                    <label>
                        Watering
                    </label>

                    <select name="watering">

                        <option value="">
                            Select
                        </option>

                        @foreach([
                        'Low',
                        'Moderate',
                        'Frequent'
                        ] as $option)

                        <option
                            value="{{ $option }}"
                            @selected(
                            old( 'watering' ,
                            $product?->watering
                            ) === $option
                            )>

                            {{ $option }}

                        </option>

                        @endforeach

                    </select>

                </div>


                <div class="admin-field">

                    <label>
                        Difficulty
                    </label>

                    <select name="difficulty">

                        <option value="">
                            Select
                        </option>

                        @foreach([
                        'Easy',
                        'Moderate',
                        'Advanced'
                        ] as $option)

                        <option
                            value="{{ $option }}"
                            @selected(
                            old( 'difficulty' ,
                            $product?->difficulty
                            ) === $option
                            )>

                            {{ $option }}

                        </option>

                        @endforeach

                    </select>

                </div>

            </div>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="pet_friendly"
                    value="1"
                    @checked(
                    old( 'pet_friendly' ,
                    $product?->pet_friendly
                )
                )>

                <span>
                    Pet friendly
                </span>

            </label>

        </div>



        {{-- =====================================================
    PRODUCT VARIANTS
===================================================== --}}

        <div class="admin-card admin-card-spacing">

            <div class="admin-card-heading">

                <div>

                    <h3>
                        Variants
                    </h3>

                    <p>
                        Add sizes, pot sizes or other options.
                    </p>

                </div>


                <button
                    type="button"
                    id="addVariant"
                    class="btn btn-light">

                    <i data-lucide="plus"></i>

                    Add Variant

                </button>

            </div>


            <div id="variantRows">

                @foreach($existingVariants as $index => $variant)

                <div class="variant-admin-row">

                    <div class="admin-field">

                        <label>
                            Name
                        </label>

                        <input
                            type="text"
                            name="variants[{{ $index }}][name]"
                            value="{{ $variant['name'] ?? '' }}"
                            placeholder="Example: Medium">

                    </div>


                    <div class="admin-field">

                        <label>
                            Price
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="variants[{{ $index }}][price]"
                            value="{{ $variant['price'] ?? '' }}">

                    </div>


                    <div class="admin-field">

                        <label>
                            Stock
                        </label>

                        <input
                            type="number"
                            min="0"
                            name="variants[{{ $index }}][stock_quantity]"
                            value="{{ $variant['stock_quantity'] ?? 0 }}">

                    </div>


                    <button
                        type="button"
                        class="remove-variant">

                        <i data-lucide="trash-2"></i>

                    </button>

                </div>

                @endforeach

            </div>

        </div>


    </div>



    {{-- =====================================================
    RIGHT COLUMN
===================================================== --}}

    <div>


        <div class="admin-card">

            <div class="admin-card-heading">

                <div>

                    <h3>
                        Product Images
                    </h3>

                    <p>
                        Upload and manage product photos.
                    </p>

                </div>

            </div>


            @if($product?->images?->count())

            <p class="validation-alert" role="alert" id="image-order-error" hidden>
                We couldn’t save the image order. Please try dragging the images again.
            </p>
            <div
                class="admin-image-manager"
                id="productImageManager"
                data-sort-url="{{ route('admin.products.images.sort', $product) }}">

                @foreach(
                $product->images
                ->sortBy('sort_order')
                as $image
                )

                <div class="admin-image-item" draggable="true" data-image-id="{{ $image->id }}">

                    <div class="admin-image-preview">
                        <div class="image-drag-handle">

                            <i data-lucide="grip-vertical"></i>

                        </div>

                        <img
                            src="{{ asset(
                                'storage/' .
                                $image->image
                            ) }}"
                            alt="{{ $product->name }}">

                        @if($image->is_primary)

                        <span class="primary-image-badge">

                            <i data-lucide="star"></i>

                            Primary

                        </span>

                        @endif

                    </div>


                    <div class="admin-image-actions">

                        @unless($image->is_primary)

                        <button
                            type="submit"
                            form="primary-image-{{ $image->id }}"
                            class="admin-image-action">

                            <i data-lucide="star"></i>

                            Make Primary

                        </button>

                        @endunless


                        <button
                            type="submit"
                            form="delete-image-{{ $image->id }}"
                            class="admin-image-action danger"
                            onclick="return confirm('Delete this image?')">

                            <i data-lucide="trash-2"></i>

                            Delete

                        </button>

                    </div>

                </div>

                @endforeach

            </div>

            @endif

            <div class="admin-field image-upload-field">

                <label for="product-images">
                    Add Images
                </label>

                <input
                    type="file"
                    name="images[]"
                    id="product-images"
                    aria-describedby="photo-limits photo-error"
                    data-file-limit="{{ min(5 * 1024 * 1024, ini_parse_quantity(ini_get('upload_max_filesize')) ?: PHP_INT_MAX) }}"
                    data-post-limit="{{ ini_parse_quantity(ini_get('post_max_size')) }}"
                    data-file-count="{{ (int) ini_get('max_file_uploads') }}"
                    accept="image/jpeg,image/png,image/webp"
                    multiple>

                <small id="photo-limits">JPG, PNG or WebP. Maximum 5 MB each, subject to server limits.</small>
                <p id="photo-error" class="field-error" role="alert" hidden></p>

            </div>

            @if(!$product?->images?->count())

            <div class="admin-no-images" id="empty-product-images">

                <i data-lucide="image"></i>

                <p>
                    No product images uploaded yet.
                </p>

            </div>

            @endif


            <div class="admin-image-manager" id="photo-previews" aria-label="Selected photos" role="list" hidden></div>
            <template id="photo-preview">
                <div class="pending-photo" role="listitem">
                    <div class="admin-image-preview">
                        <img alt="">
                    </div>
                    <small role="status">Selected</small>
                </div>
            </template>

        </div>


        <div class="admin-card admin-card-spacing">

            <h3>
                Product Display
            </h3>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="status"
                    value="1"
                    @checked(
                    old( 'status' ,
                    $product?->status ?? true
                )
                )>

                <span>
                    Active
                </span>

            </label>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="featured"
                    value="1"
                    @checked(
                    old( 'featured' ,
                    $product?->featured
                )
                )>

                <span>
                    Featured product
                </span>

            </label>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="best_seller"
                    value="1"
                    @checked(
                    old( 'best_seller' ,
                    $product?->best_seller
                )
                )>

                <span>
                    Best Seller
                </span>

            </label>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="new_arrival"
                    value="1"
                    @checked(
                    old( 'new_arrival' ,
                    $product?->new_arrival
                )
                )>

                <span>
                    New Arrival
                </span>

            </label>

        </div>


        <div class="admin-card admin-card-spacing">

            <h3>
                SEO
            </h3>


            <div class="admin-field">

                <label>
                    Meta Title
                </label>

                <input
                    type="text"
                    name="meta_title"
                    value="{{ old(
                'meta_title',
                $product?->meta_title
            ) }}">

            </div>


            <div class="admin-field">

                <label>
                    Meta Description
                </label>

                <textarea
                    name="meta_description"
                    rows="4">{{ old(
                'meta_description',
                $product?->meta_description
            ) }}</textarea>

            </div>

        </div>


    </div>

</div>