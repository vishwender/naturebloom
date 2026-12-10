@extends('layouts.store')
@section('title', 'My Account | Nature Bloom')
@section('content')
<section class="section"><div class="container">
<div class="section-header"><div><p class="section-eyebrow">My account</p><h1 class="section-title">Hello, {{ $user->name }}.</h1></div>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline" type="submit">Sign out</button></form></div>
@if(session('success'))<p class="contact-success" role="status">{{ session('success') }}</p>@endif
<div class="account-layout">
<div>
<section class="checkout-card" aria-labelledby="orders-title"><h2 id="orders-title">Your orders</h2>
@forelse($orders as $order)
<article class="account-order"><div><strong>{{ $order->order_number }}</strong><p>{{ $order->created_at->format('d M Y') }} · {{ ucfirst(str_replace('_', ' ', $order->status)) }}</p><p>Payment: {{ ucfirst($order->payment_status) }}</p></div><div><strong>₹{{ number_format((float) $order->total, 2) }}</strong><p><a class="section-link" href="{{ route('checkout.success', ['token' => $order->public_token]) }}">View order →</a></p></div></article>
@empty<p>No orders yet. Orders you place while signed in will appear here.</p><a class="btn btn-primary" href="{{ route('shop.index') }}">Explore the shop</a>@endforelse
{{ $orders->links('components.store.pagination') }}
</section>
<section class="checkout-card account-form" aria-labelledby="password-title"><h2 id="password-title">Change password</h2>
@if($errors->password->any())<div class="cart-error" role="alert">{{ $errors->password->first() }}</div>@endif
<form method="POST" action="{{ route('account.password') }}">@csrf @method('PUT')
@foreach(['current_password' => 'Current password', 'password' => 'New password (at least 8 characters)', 'password_confirmation' => 'Confirm new password'] as $field => $label)
<div class="checkout-field"><label for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required></div>
@endforeach
<button type="submit" class="btn btn-outline">Update password</button></form></section>
</div>
<section class="checkout-card" aria-labelledby="address-title"><h2 id="address-title">Your details & delivery address</h2><p>{{ $user->email }}</p><p>Save your address to fill in checkout next time.</p>
<form method="POST" action="{{ route('account.update') }}">@csrf @method('PATCH')
@foreach(['name' => ['Full name', 255], 'phone' => ['Phone', 20], 'address_line1' => ['Address line 1', 500], 'address_line2' => ['Address line 2 (optional)', 500], 'city' => ['City', 150], 'state' => ['State', 150], 'postal_code' => ['Postal code', 20]] as $field => [$label, $limit])
<div class="checkout-field"><label for="address-{{ $field }}">{{ $label }}</label><input id="address-{{ $field }}" name="{{ $field }}" type="{{ $field === 'phone' ? 'tel' : 'text' }}" maxlength="{{ $limit }}" value="{{ old($field, $field === 'name' ? $user->name : ($user->delivery_address[$field] ?? '')) }}" @required($field !== 'address_line2')>
@error($field)<p class="contact-error">{{ $message }}</p>@enderror</div>
@endforeach
<button type="submit" class="btn btn-primary">Save details</button></form></section>
</div></div></section>
@endsection
