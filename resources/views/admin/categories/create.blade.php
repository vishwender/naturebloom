@extends('admin.layout')

@section('title', $selectedParent ? 'Add Subcategory' : 'Add Category')
@section('page-title', $selectedParent ? 'Add Subcategory' : 'Add Category')

@section('content')

<div class="admin-page-header">

    <div>

        <h2>
            {{ $selectedParent ? 'Create Subcategory' : 'Create Category' }}
        </h2>

        <p>
            @if($selectedParent)
                Add a subcategory under {{ $selectedParent->pathLabel() }}.
            @else
                Select a parent category to create a subcategory.
            @endif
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
    action="{{ route('admin.categories.store') }}"
    enctype="multipart/form-data">

    @csrf


    @include('admin.categories._form')


    <div class="admin-form-actions">

        <button
            type="submit"
            class="btn btn-primary">

            <i data-lucide="save"></i>

            Save Category

        </button>

    </div>

</form>

@endsection
