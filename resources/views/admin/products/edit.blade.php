@extends('admin.layout')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

<div class="admin-page-header">

    <div>

        <h2>
            Edit {{ $product->name }}
        </h2>

        <p>
            Update product information and inventory.
        </p>

    </div>


    <div class="admin-header-actions">

        <a
            href="{{ route('products.show', $product) }}"
            target="_blank"
            class="btn btn-light">

            <i data-lucide="eye"></i>

            View Product

        </a>


        <a
            href="{{ route('admin.products.index') }}"
            class="btn btn-light">

            Back

        </a>

    </div>

</div>


<form
    method="POST"
    action="{{ route('admin.products.update', $product) }}"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')


    @include('admin.products._form')


    <div class="admin-form-actions">

        <button
            type="submit"
            class="btn btn-primary">

            <i data-lucide="save"></i>

            Update Product

        </button>

    </div>

</form>

{{-- =====================================================
    IMAGE MANAGEMENT FORMS

    These must remain OUTSIDE the main product edit form.
===================================================== --}}

@foreach($product->images as $image)

@unless($image->is_primary)

<form
    id="primary-image-{{ $image->id }}"
    method="POST"
    action="{{ route(
                'admin.products.images.primary',
                [
                    'product' => $product,
                    'image' => $image,
                ]
            ) }}"
    class="hidden-admin-form">

    @csrf
    @method('PATCH')

</form>

@endunless


<form
    id="delete-image-{{ $image->id }}"
    method="POST"
    action="{{ route(
            'admin.products.images.destroy',
            [
                'product' => $product,
                'image' => $image,
            ]
        ) }}"
    class="hidden-admin-form">

    @csrf
    @method('DELETE')

</form>

@endforeach

@endsection