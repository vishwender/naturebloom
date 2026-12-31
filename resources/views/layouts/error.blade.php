{{-- Styles are inline and nothing here needs the database, a session or built assets, so this page still loads when those fail. --}}
@php
    $isAdmin = request()->is('admin', 'admin/*');
    $previous = url()->previous();
    $canGoBack = str_starts_with($previous, url('/').'/') && ! (request()->isMethod('GET') && $previous === url()->full());
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | Nature Bloom Flower Nursery</title>
    <link rel="icon" type="image/jpeg" sizes="150x150" href="{{ asset('nature-bloom-logo.jpg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Playfair+Display:wght@700;800&amp;display=swap">
    <style>
        * { box-sizing: border-box; }
        body { display: flex; flex-direction: column; min-height: 100vh; margin: 0; background: #f8f5ec; color: #17251c; font: 16px/1.6 Inter, system-ui, sans-serif; }
        a { color: #154734; }
        a:focus-visible, input:focus-visible, button:focus-visible { outline: 3px solid #2e7d32; outline-offset: 3px; }
        header { padding: 16px 20px; background: #fff; border-bottom: 1px solid #e1e6e0; }
        .logo { display: flex; align-items: center; justify-content: center; gap: 12px; color: #103d29; font: 800 24px/1.1 'Playfair Display', Georgia, serif; text-decoration: none; }
        .logo img { border-radius: 50%; }
        .logo small { display: block; margin-top: 4px; font: 600 11px/1.4 Inter, system-ui, sans-serif; letter-spacing: .2em; text-transform: uppercase; }
        main { width: 100%; max-width: 620px; margin: auto; padding: 48px 20px 64px; text-align: center; }
        h1 { margin: 0 0 14px; color: #154734; font: 700 clamp(30px, 6vw, 44px)/1.15 'Playfair Display', Georgia, serif; }
        p { margin: 0 0 14px; }
        form { display: flex; gap: 8px; margin: 26px 0 0; }
        input { flex: 1; min-width: 0; min-height: 50px; padding: 0 16px; border: 1px solid #b9c5bc; border-radius: 10px; background: #fff; color: inherit; font: inherit; }
        .actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin: 26px 0; }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 50px; padding: 0 24px; border: 1px solid #154734; border-radius: 10px; background: #fff; color: #154734; font: 700 16px/1.2 Inter, system-ui, sans-serif; text-decoration: none; cursor: pointer; }
        .btn-primary { background: #154734; color: #fff; }
        @media (max-width: 480px) { .actions .btn { width: 100%; } }
    </style>
</head>
<body>
    <header>
        <a class="logo" href="{{ route('home') }}">
            <img src="{{ asset('nature-bloom-logo.jpg') }}" width="58" height="58" alt="">
            <span>Nature Bloom<small>Flower Nursery</small></span>
        </a>
    </header>
    <main>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        @if(! $isAdmin)
            @yield('search')
        @endif
        @sectionMissing('hide-actions')
            <div class="actions">
                @if($canGoBack && View::hasSection('back'))
                    <a class="btn btn-primary" href="{{ $previous }}">@yield('back')</a>
                @endif
                @if($isAdmin)
                    <a class="btn" href="{{ route('admin.dashboard') }}">Go to the dashboard</a>
                @else
                    <a class="btn" href="{{ route('shop.index') }}">Browse all plants</a>
                    <a class="btn" href="{{ route('home') }}">Go to the home page</a>
                @endif
            </div>
        @endif
        @if(! $isAdmin)
            <p>Need help? <a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat() }}">Chat with us on WhatsApp</a></p>
        @endif
    </main>
</body>
</html>
