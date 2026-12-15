@extends('admin.layout')
@section('title','Storefront')
@section('page-title','Storefront')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ route('admin.storefront.update') }}" class="nb-fields">
@csrf @method('PUT')
@foreach(['headline','announcement','delivery','address','hours','email','instagram','facebook','youtube'] as $key)
<label>{{ ucfirst($key) }}<input name="{{ $key }}" value="{{ old($key,$site[$key]) }}"></label>
@endforeach
<label>WhatsApp number with country code<input name="number" required value="{{ old('number',config('services.whatsapp.enquiry_number')) }}"></label>
@foreach(['hero','seasonal','indoor'] as $key)
<label>{{ ['seasonal' => 'Flowering Plants', 'indoor' => 'Indoor & Ornamental Plants'][$key] ?? ucfirst($key) }} banner<img src="{{ url($site[$key]) }}" width="160" alt=""><input type="file" accept="image/jpeg,image/png,image/webp" name="{{ $key }}"></label>
@endforeach
<label>Replace gallery with real nursery photos (up to 12, 4 MB each)<input type="file" accept="image/jpeg,image/png,image/webp" multiple name="gallery[]"></label>
<div class="nb-gallery">@foreach($site['gallery'] as $photo)<img src="{{ url($photo) }}" alt="">@endforeach</div>
<label>Clear gallery <input type="checkbox" name="clear_gallery" value="1"></label>
<button class="btn btn-primary">Save storefront</button>
</form>
@endsection
