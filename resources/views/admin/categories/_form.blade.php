@php
$category = $category ?? null;
@endphp


<div class="admin-form-grid">


    <div class="admin-card">

        <h3>
            Category Information
        </h3>


        <div class="admin-field">

            <label for="name">
                Category Name *
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category?->name) }}"
                required>

            @error('name')
            <small class="field-error">
                {{ $message }}
            </small>
            @enderror

        </div>


        <div class="admin-field">

            <label for="slug">
                Slug
            </label>

            <input
                type="text"
                id="slug"
                name="slug"
                value="{{ old('slug', $category?->slug) }}"
                placeholder="Leave blank to generate automatically">

            @error('slug')
            <small class="field-error">
                {{ $message }}
            </small>
            @enderror

        </div>


        <div class="admin-field">

            <label for="parent_id">
                Parent Category
            </label>

            <select
                id="parent_id"
                name="parent_id">

                <option value="">
                    None (top-level category)
                </option>

                @foreach($parents as $parentId => $parentLabel)

                <option
                    value="{{ $parentId }}"
                    @selected(old('parent_id', $category?->parent_id ?? $selectedParent?->id ?? null) == $parentId)>

                    {{ $parentLabel }}

                </option>

                @endforeach

            </select>

            <small>Only parents that keep the entire branch within three levels are available.</small>

            @error('parent_id')
                <small class="field-error">{{ $message }}</small>
            @enderror

        </div>


        <div class="admin-field">

            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                rows="5">{{ old(
                    'description',
                    $category?->description
                ) }}</textarea>

        </div>

    </div>


    <div>

        <div class="admin-card">

            <h3>
                Category Image
            </h3>


            @if($category?->image)

            <div class="admin-current-image">

                <img
                    src="{{ asset('storage/' . $category->image) }}"
                    alt="{{ $category->name }}">

            </div>

            @endif


            <div class="admin-field">

                <input
                    type="file"
                    name="image"
                    accept="image/*">

                <small>
                    Recommended: 1200 × 800 px
                </small>

            </div>

        </div>


        <div class="admin-card admin-card-spacing">

            <h3>
                Display Settings
            </h3>


            <div class="admin-field">

                <label for="sort_order">
                    Sort Order
                </label>

                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    min="0"
                    value="{{ old(
                        'sort_order',
                        $category?->sort_order ?? 0
                    ) }}">

            </div>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="featured"
                    value="1"
                    @checked(
                    old( 'featured' ,
                    $category?->featured
                )
                )>

                <span>
                    Featured category
                </span>

            </label>


            <label class="admin-toggle-row">

                <input
                    type="checkbox"
                    name="status"
                    value="1"
                    @checked(
                    old( 'status' ,
                    $category?->status ?? true
                )
                )>

                <span>
                    Active
                </span>

            </label>

        </div>

    </div>

</div>
