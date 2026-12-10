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

    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])

</head>

<body>

    @include('components.store.header')

    <main>
        @yield('content')
    </main>

    @include('components.store.footer')

</body>

</html>
