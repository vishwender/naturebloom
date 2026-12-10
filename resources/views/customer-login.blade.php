@extends('layouts.store')
@section('title', 'Welcome back | Nature Bloom')
@section('content')
<section class="section"><div class="container account-auth"><div class="checkout-card">
<p class="section-eyebrow">Nature Bloom accounts</p>
<h1 class="section-title">Welcome back</h1>
@if(session('success'))<p class="contact-success" role="status">{{ session('success') }}</p>@endif
<form method="POST" action="{{ route('login.store') }}" class="account-form">
@csrf
@php($fields = ['email' => ['Email address', 'email', 'username'], 'password' => ['Password', 'password', 'current-password']])
@foreach($fields as $field => [$label, $type, $autocomplete])
    <div class="checkout-field">
        <label for="{{ $field }}">{{ $label }}</label>
        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" required
            @if($type !== 'password') value="{{ old($field, $field === 'email' ? ($email ?? '') : '') }}" maxlength="255" @else  @endif>
        @error($field)<p class="contact-error">{{ $message }}</p>@enderror
    </div>
@endforeach
<label class="admin-checkbox"><input type="checkbox" name="remember" value="1"> Remember me</label><p><a class="section-link" href="{{ route('password.request') }}">Forgot your password?</a></p>
<button class="btn btn-primary" type="submit">Sign in</button>
</form>
<p><a class="section-link" href="{{ route('login') }}">Sign in</a> · <a class="section-link" href="{{ route('register') }}">Create an account</a></p>
</div></div></section>
@endsection
