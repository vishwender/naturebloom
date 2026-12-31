@extends('admin.layout')
@section('title','New order')
@section('page-title','New order')
@section('content')
<form method="post" action="{{ $enquiry ? route('admin.enquiries.order', $enquiry) : route('admin.orders.store') }}" class="order-editor">
    @csrf
    <input type="hidden" name="submission_id" value="{{ Str::uuid() }}">
    <section class="admin-card">
        <h2><i data-lucide="user-round" aria-hidden="true"></i> Customer details</h2>
        <div class="order-fields admin-field">
            <label>Customer name
                <input required name="customer_name" maxlength="150" placeholder="Full name" value="{{ old('customer_name', $enquiry?->customer_name) }}">
            </label>
            <label>Phone
                <input required type="tel" name="phone" placeholder="Mobile number" value="{{ old('phone', $enquiry?->phone) }}">
            </label>
            @unless ($enquiry)
                <label class="order-wide">Order source
                    <select name="source">
                        @foreach (['whatsapp' => 'WhatsApp', 'phone' => 'Phone', 'walk-in' => 'Walk-in'] as $source => $label)
                            <option value="{{ $source }}" @selected(old('source') === $source)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endunless
        </div>
        @if ($enquiry)
            <input type="hidden" name="source" value="whatsapp">
            <p class="order-reference">WhatsApp enquiry <strong>{{ $enquiry->reference }}</strong></p>
            <div class="order-reference">
                Customer asked for:
                <ul>
                    @foreach ($requested as $item)
                        <li>{{ $item['label'] }}@unless ($item['available']) — <strong>no longer available</strong>@endunless</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
    <section class="admin-card">
        <h2><i data-lucide="truck" aria-hidden="true"></i> Delivery details</h2>
        <div class="order-fields admin-field">
            <label>Delivery method
                <select name="delivery_method">
                    <option value="pickup">Nursery Pickup</option>
                    <option value="delivery" @selected(old('delivery_method') === 'delivery')>Home Delivery</option>
                </select>
            </label>
            <label>Delivery charge (₹)
                <input required type="number" step=".01" min="0" max="99999" name="delivery_charge" value="{{ old('delivery_charge', 0) }}">
            </label>
            <label class="order-wide">Delivery address
                <input name="address_line1" maxlength="500" placeholder="Full address including PIN" value="{{ old('address_line1') }}">
            </label>
        </div>
    </section>
    <section class="admin-card order-wide">
        <h2><i data-lucide="shopping-cart" aria-hidden="true"></i> Order items</h2>
        <div data-lines data-index="{{ count(old('items', $lines)) }}">
            @foreach (array_values(old('items', $lines)) as $index => $item)
                <div class="nb-line admin-field">
                    <label>Product
                        <select required name="items[{{ $index }}][product]">
                            <option value="">Choose product</option>
                            @foreach($products as $product)
                                @if(config('services.quote_only') || $product->variants->isEmpty())
                                    <option value="{{ $product->id }}:0" @selected(($item['product']??'')===$product->id.':0')>{{ $product->name }}@if($product->current_price > 0) (₹{{ $product->current_price }})@endif</option>
                                @endif
                                @foreach($product->variants as $variant)
                                    <option value="{{ $product->id }}:{{ $variant->id }}" @selected(($item['product']??'')===$product->id.':'.$variant->id)>{{ $product->name }} · {{ $variant->name }}@if(($variant->sale_price ?? $variant->price ?? $product->current_price) > 0) (₹{{ $variant->sale_price ?? $variant->price ?? $product->current_price }})@endif</option>
                                @endforeach
                            @endforeach
                        </select>
                    </label>
                    <label>Quantity
                        <input type="number" min="1" max="999" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" required>
                    </label>
                    <label>Agreed unit price (₹)
                        <input type="number" step="0.01" min="0.01" max="99999" name="items[{{ $index }}][unit_price]" placeholder="0.00" value="{{ $item['unit_price'] ?? '' }}" required>
                    </label>
                    <button type="button" class="btn" data-remove>Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn" data-add><i data-lucide="plus" aria-hidden="true"></i> Add product</button>
        <div class="admin-form-actions">
            <a class="btn" href="{{ $enquiry ? route('admin.enquiries.index') : route('admin.orders.index') }}">Cancel</a>
            <button class="btn btn-primary"><i data-lucide="check-circle-2" aria-hidden="true"></i> Create confirmed order</button>
        </div>
    </section>
</form>
@endsection
