@extends('admin.layout')

@section('title', 'Storefront')
@section('page-title', 'Storefront')

@section('content')
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.storefront.update') }}" class="storefront-editor">
        @csrf
        @method('PUT')

        <div class="storefront-toolbar">
            <a class="btn btn-light" href="{{ route('home') }}" target="_blank" rel="noopener">
                <i data-lucide="external-link" aria-hidden="true"></i> View website
            </a>
            <button class="btn btn-primary" type="submit">
                <i data-lucide="save" aria-hidden="true"></i> Save storefront
            </button>
        </div>

        <div class="storefront-columns">
            <div>
                <section class="admin-card">
                    <h2><i data-lucide="store" aria-hidden="true"></i> Homepage text</h2>
                    @foreach (['headline' => ['Headline', 40], 'announcement' => ['Announcement', 48], 'delivery' => ['Delivery message', 65]] as $key => [$label, $limit])
                        <div class="admin-field">
                            <label for="{{ $key }}">{{ $label }} <span>Up to {{ $limit }} characters</span></label>
                            <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $site[$key]) }}" maxlength="{{ $limit }}" required>
                        </div>
                    @endforeach
                </section>

                <section class="admin-card">
                    <h2><i data-lucide="map-pin" aria-hidden="true"></i> Nursery details</h2>
                    <div class="admin-field">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="2" maxlength="255" required>{{ old('address', $site['address']) }}</textarea>
                    </div>
                    <div class="admin-field">
                        <label for="hours">Opening hours</label>
                        <input id="hours" name="hours" value="{{ old('hours', $site['hours']) }}" maxlength="80" required>
                    </div>
                    <div class="admin-field">
                        <label for="number">WhatsApp number</label>
                        <input id="number" type="tel" inputmode="numeric" name="number" required maxlength="15" aria-describedby="number-help"
                               value="{{ old('number', config('services.whatsapp.enquiry_number')) }}">
                        <small id="number-help">Include the country code. Use digits only, without + or spaces.</small>
                    </div>
                    <div class="admin-field">
                        <label for="email">Email <span>Optional</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email', $site['email']) }}" maxlength="150">
                    </div>
                </section>
            </div>

            <div>
                <section class="admin-card storefront-banner">
                    <h2><i data-lucide="image" aria-hidden="true"></i> Main banner</h2>
                    <p id="hero-help">Choose a JPG, PNG or WebP file up to 4 MB.</p>
                    <img src="{{ url($site['hero']) }}" alt="Current main banner">
                    <label for="hero">Replace banner</label>
                    <input id="hero" type="file" accept="image/jpeg,image/png,image/webp" name="hero" aria-describedby="hero-help">
                </section>

                <section class="admin-card">
                    <h2><i data-lucide="messages-square" aria-hidden="true"></i> Social links</h2>
                    <p>Leave a field blank to remove the link.</p>
                    @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube'] as $key => $label)
                        <div class="admin-field">
                            <label for="{{ $key }}">{{ $label }}</label>
                            <input id="{{ $key }}" type="url" name="{{ $key }}" placeholder="https://" maxlength="255" value="{{ old($key, $site[$key]) }}">
                        </div>
                    @endforeach
                </section>
            </div>
        </div>
    </form>
@endsection
