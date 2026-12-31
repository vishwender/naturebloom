<!doctype html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <link rel="icon" type="image/jpeg" sizes="150x150" href="{{ asset('nature-bloom-logo.jpg') }}">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Admin')
        | Nature Bloom
    </title>

    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])

</head>

<body class="admin-body">

    <div class="admin-shell">


        <aside class="admin-sidebar">

            <a
                href="{{ route('admin.dashboard') }}"
                class="admin-brand">

                <img src="{{ asset('nature-bloom-logo.jpg') }}" alt="" width="42" height="42">

                <div>

                    <strong>
                        Nature Bloom
                    </strong>

                    <span>
                        Admin
                    </span>

                </div>

            </a>


            <button type="button" class="admin-menu-button" aria-expanded="false" aria-controls="admin-nav">
                <i data-lucide="menu" aria-hidden="true"></i>
                Menu
            </button>

            <nav class="admin-nav" id="admin-nav">

                <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>

                    <i data-lucide="layout-dashboard"></i>

                    Dashboard

                </a>


                <a href="{{ route('admin.products.index') }}" @if(request()->routeIs('admin.products.*')) aria-current="page" @endif>

                    <i data-lucide="package"></i>

                    Products

                </a>


                <a href="{{ route('admin.categories.index') }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>

                    <i data-lucide="folder-tree"></i>

                    Categories

                </a>

                <a href="{{ route('admin.storefront.edit') }}" @if(request()->routeIs('admin.storefront.*')) aria-current="page" @endif><i data-lucide="store"></i>Storefront</a>
                <a href="{{ route('admin.orders.index') }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif>

                    <i data-lucide="shopping-cart"></i>

                    Orders

                </a>

                <a href="{{ route('admin.enquiries.index') }}" @if(request()->routeIs('admin.enquiries.*')) aria-current="page" @endif>
                    <i data-lucide="message-circle" aria-hidden="true"></i> WhatsApp Enquiries
                </a>

                <a href="{{ route('admin.contact-messages.index') }}" @if(request()->routeIs('admin.contact-messages.index')) aria-current="page" @endif>
                    <i data-lucide="messages-square" aria-hidden="true"></i>
                    Contact Messages
                </a>


                <a
                    href="{{ route('home') }}"
                    target="_blank">

                    <i data-lucide="external-link"></i>

                    View Website

                </a>

            </nav>


            <form
                method="POST"
                action="{{ route('admin.logout') }}">

                @csrf

                <button class="admin-logout">

                    <i data-lucide="log-out"></i>

                    Logout

                </button>

            </form>

        </aside>


        <main class="admin-main">

            <header class="admin-topbar">

                <div>

                    <h1>
                        @yield('page-title')
                    </h1>

                </div>


                <div class="admin-user">

                    <i data-lucide="circle-user-round"></i>

                    {{ auth()->user()->name }}

                </div>

            </header>


            <div class="admin-content">

                <x-validation-errors />
                @if(session('success'))

                <div class="admin-alert">

                    {{ session('success') }}

                </div>

                @endif


                @yield('content')

            </div>

        </main>

    </div>

</body>

</html>
