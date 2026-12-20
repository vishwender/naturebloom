@extends('admin.layout')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')

<div class="admin-page-header">

    <div>

        <h2>
            Add Product
        </h2>

        <p>
            Add a new product to Nature Bloom Flower Nursery.
        </p>

    </div>


    <a
        href="{{ route('admin.products.index') }}"
        class="btn btn-light">

        Back

    </a>

</div>


<form
    data-create-product
    method="POST"
    action="{{ route('admin.products.store') }}"
    enctype="multipart/form-data">

    @csrf


    @include('admin.products._form')


    <p data-save-progress role="status" hidden></p>
    <div data-save-error class="validation-alert" role="alert" hidden></div>
    <div class="admin-form-actions">

        <button
            type="submit"
            class="btn btn-primary">

            <i data-lucide="save"></i>

            Save Product

        </button>

    </div>

</form>

@endsection