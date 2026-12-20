@extends('admin.layout')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')

<div class="admin-page-header">

    <div>
        <h2>Product Categories</h2>
        <p>
            Manage plant, flower, pot and gardening categories.
        </p>
    </div>

    <a
        href="{{ route('admin.categories.create') }}"
        class="btn btn-primary">

        <i data-lucide="plus"></i>

        Add Category

    </a>

</div>

<x-admin.catalog-filters :action="route('admin.categories.index')" search="Category name or slug">
    <select name="parent" aria-label="Category hierarchy" class="admin-filter-select">
        <option value="">All categories</option>
        <option value="root" @selected(request('parent') === 'root')>Top-level categories</option>
        <option value="children" @selected(request('parent') === 'children')>All subcategories</option>
        <optgroup label="Subcategories of">
            @foreach($parents as $id => $name)
                <option value="{{ $id }}" @selected(request('parent') === (string) $id)>Under {{ $name }}</option>
            @endforeach
        </optgroup>
    </select>
</x-admin.catalog-filters>

<div class="admin-card">

    <div class="admin-table-wrap">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Category</th>
                    <th>Parent</th>
                    <th>Products</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th class="table-actions">
                        Actions
                    </th>
                </tr>

            </thead>


            <tbody>

                @forelse($categories as $category)

                <tr>

                    <td>

                        <div class="admin-category-info">

                            <div class="admin-category-thumb">

                                @if($category->image)

                                <img
                                    src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name }}">

                                @else

                                <i data-lucide="leaf"></i>

                                @endif

                            </div>


                            <div>

                                <strong>
                                    {{ $category->name }}
                                </strong>

                                <small>
                                    {{ $category->slug }}
                                </small>

                            </div>

                        </div>

                    </td>


                    <td>
                        {{ $category->parent?->name ?? '—' }}
                    </td>


                    <td>
                        {{ $category->products_count }}
                    </td>


                    <td>

                        @if($category->featured)

                        <span class="admin-badge success">
                            Featured
                        </span>

                        @else

                        <span class="admin-badge neutral">
                            No
                        </span>

                        @endif

                    </td>


                    <td>

                        @if($category->status)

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
                        {{ $category->sort_order }}
                    </td>


                    <td>

                        <div class="admin-table-actions">

                            @if($category->parent_id === null)
                                <a
                                    href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}"
                                    class="admin-action-button"
                                    title="Add Subcategory"
                                    aria-label="Add subcategory under {{ $category->name }}">
                                    <i data-lucide="folder-plus" aria-hidden="true"></i>
                                </a>
                            @endif

                            <a
                                href="{{ route('admin.categories.edit', $category) }}"
                                class="admin-action-button">

                                <i data-lucide="pencil"></i>

                            </a>


                            <form
                                method="POST"
                                action="{{ route('admin.categories.destroy', $category) }}"
                                onsubmit="return confirm('Delete this category?')">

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

                        No categories found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="admin-pagination">

        {{ $categories->links('components.store.pagination') }}

    </div>

</div>

@endsection
