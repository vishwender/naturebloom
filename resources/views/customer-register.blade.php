@extends('layouts.store')
@section('title', 'Create your account | Nature Bloom')
@section('content')
<section class="section"><div class="container account-auth"><div class="checkout-card">
<p class="section-eyebrow">Nature Bloom accounts</p>
<h1 class="section-title">Create your account</h1>
@if(session('success'))<p class="contact-success" role="status">{{ session('success') }}</p>@endif
<form method="POST" action="{{ route('register.store') }}" class="account-form">
@csrf
@php($fields = ['name' => ['Your name', 'text', 'name'], 'email' => ['Email address', 'email', 'email'], 'password' => ['Password (at least 8 characters)', 'password', 'new-password'], 'password_confirmation' => ['Confirm password', 'password', 'new-password']])
@foreach($fields as $field => [$label, $type, $autocomplete])
    <div class="checkout-field">
        <label for="{{ $field }}">{{ $label }}</label>
        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" required
            @if($type !== 'password') value="{{ old($field, $field === 'email' ? ($email ?? '') : '') }}" maxlength="255" @else minlength="8" @endif>
        @error($field)<p class="contact-error">{{ $message }}</p>@enderror
    </div>
@endforeach

<button class="btn btn-primary" type="submit">Create account</button>
</form>
<p><a class="section-link" href="{{ route('login') }}">Sign in</a> · <a class="section-link" href="{{ route('register') }}">Create an account</a></p>
</div></div></section>
@endsection
