<!doctype html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <link rel="icon" type="image/jpeg" sizes="150x150" href="{{ asset('nature-bloom-logo.jpg') }}">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Nature Bloom Flower Nursery')
    </title>

    <meta
        name="description"
        content="@yield('description', 'Plants, pots and gardening essentials from your local nursery.')">

    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Nature Bloom Flower Nursery')">
    <meta property="og:description" content="@yield('description', 'Plants, flowers and garden essentials in Dharamshala')">
    <meta property="og:image" content="{{ request()->routeIs('products.show') && $product->display_image ? asset('storage/'.$product->display_image->image) : url(config('services.nursery.hero')) }}">
    @if(request()->routeIs('checkout.*','account.*','cart.*','razorpay.*'))
        <meta name="robots" content="noindex,nofollow">
        <meta name="referrer" content="no-referrer">
    @endif
    @stack('seo')
    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])

</head>

<body>

    @include('components.store.header')

    <main>
        <x-validation-errors class="container" />
        @yield('content')
    </main>

    @include('components.store.footer')

    <a class="nb-float" aria-label="Chat on WhatsApp" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat(request()->routeIs('products.show') ? 'Hello Nature Bloom! I have a question about '.$product->name.' '.url()->current() : null) }}"><x-store.chat-icon/><span>Need help?<br>Chat with us</span></a>
</body>

</html>
