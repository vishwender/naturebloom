<!doctype html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <link rel="icon" type="image/jpeg" sizes="150x150" href="{{ asset('nature-bloom-logo.jpg') }}">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        Nature Bloom Admin
    </title>

    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])

</head>

<body class="admin-login-page">

    <div class="admin-login-card">

        <div class="admin-login-brand">

            <img src="{{ asset('nature-bloom-logo.jpg') }}" alt="" width="72" height="72">

            <h1>
                Nature Bloom
            </h1>

            <p>
                Flower Nursery Administration
            </p>

        </div>


        @if($errors->any())

        <div class="admin-error">

            {{ $errors->first() }}

        </div>

        @endif


        <form
            method="POST"
            action="{{ route('admin.login.submit') }}">

            @csrf


            <div class="admin-field">

                <label for="login-email">
                    Email
                </label>

                <input
                    id="login-email"
                    autocomplete="username"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus>

            </div>


            <div class="admin-field">

                <label for="login-password">
                    Password
                </label>

                <div class="admin-password-field">
                    <input
                        id="login-password"
                        autocomplete="current-password"
                        type="password"
                        name="password"
                        required>
                    <button
                        type="button"
                        class="admin-password-toggle"
                        data-admin-password-toggle
                        aria-controls="login-password"
                        aria-label="Show password"
                        hidden>
                        <i data-lucide="eye" class="admin-password-eye" aria-hidden="true"></i>
                        <i data-lucide="eye-off" class="admin-password-eye-off" aria-hidden="true"></i>
                    </button>
                </div>

            </div>


            <label class="admin-checkbox">

                <input
                    type="checkbox"
                    name="remember"
                    value="1">

                Remember me

            </label>


            <button
                type="submit"
                class="btn btn-primary admin-login-button">

                Login

            </button>

        </form>

    </div>

</body>

</html>
