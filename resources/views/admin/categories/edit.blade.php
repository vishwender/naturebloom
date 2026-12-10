@extends('admin.layout')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')

<div class="admin-page-header">

    <div>

        <h2>
            Edit {{ $category->name }}
        </h2>

        <p>
            Update category details.
        </p>

    </div>

    <a
        href="{{ route('admin.categories.index') }}"
        class="btn btn-light">

        Back

    </a>

</div>


<form
    method="POST"
    action="{{ route('admin.categories.update', $category) }}"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')


    @include('admin.categories._form')


    <div class="admin-form-actions">

        <button
            type="submit"
            class="btn btn-primary">

            <i data-lucide="save"></i>

            Update Category

        </button>

    </div>

</form>

@endsection