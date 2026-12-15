@extends('admin.layout')
@section('title','New order')
@section('page-title','New order')
@section('content')
<form method="post" action="{{ route('admin.orders.store') }}" class="nb-fields">
@csrf
<input type="hidden" name="submission_id" value="{{ Str::uuid() }}">
<label>Source<select name="source">@foreach(['whatsapp','phone','walk-in'] as $source)<option value="{{ $source }}" @selected(old('source')===$source)>{{ ucfirst($source) }}</option>@endforeach</select></label>
<label>Customer<input required name="customer_name" value="{{ old('customer_name') }}"></label>
<label>Phone<input required name="phone" value="{{ old('phone') }}"></label>
<label>Delivery method<select name="delivery_method"><option value="pickup">Nursery Pickup</option><option value="delivery" @selected(old('delivery_method')==='delivery')>Home Delivery</option></select></label>
<label>Full delivery address including PIN<input name="address_line1" value="{{ old('address_line1') }}"></label>
<label>Delivery charge<input type="number" step=".01" min="0" name="delivery_charge" value="{{ old('delivery_charge',0) }}"></label>
<div data-lines data-index="{{ count(old('items',[[]])) }}">
@foreach(array_values(old('items',[[]])) as $index=>$item)
<div class="nb-line">
<label>Product<select required name="items[{{ $index }}][product]">
<option value="">Choose product</option>
@foreach($products as $product)
@forelse($product->variants as $variant)
<option value="{{ $product->id }}:{{ $variant->id }}" @selected(($item['product']??'')===$product->id.':'.$variant->id)>{{ $product->name }} · {{ $variant->name }} (₹{{ $variant->sale_price ?? $variant->price ?? $product->current_price }})</option>
@empty
<option value="{{ $product->id }}:0" @selected(($item['product']??'')===$product->id.':0')>{{ $product->name }} (₹{{ $product->current_price }})</option>
@endforelse
@endforeach
</select></label>
<label>Quantity<input type="number" min="1" max="999" name="items[{{ $index }}][quantity]" value="{{ $item['quantity']??1 }}" required></label>
<label>Agreed unit price (₹)<input type="number" step="0.01" min="0.01" max="99999" name="items[{{ $index }}][unit_price]" value="{{ $item['unit_price'] ?? '' }}" required></label>
<button type="button" data-remove>Remove</button>
</div>
@endforeach
</div>
<button type="button" data-add>Add product</button>
<button class="btn btn-primary">Create confirmed order</button>
</form>
@endsection
