<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow w-full max-w-sm">
        <h1 class="text-2xl font-bold mb-6 text-center text-slate-800">Login</h1>

        <div id="login-alert-container">
            @if ($errors->any())
                <x-alert type="error">
                    {{ $errors->first() }}
                </x-alert>
            @endif

            @if (session('lockout_seconds'))
                <x-alert type="warning" id="lockout-box">
                    Terlalu banyak percobaan login. Coba lagi dalam
                    <span id="countdown" class="font-bold"></span>.
                </x-alert>
            @endif
        </div>

        <form id="login-form" action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-field label="Email" name="email" type="email" :show-error="false" />
            <x-form-field label="Password" name="password" type="password" :show-error="false" />

            <x-button id="login-btn" type="submit" variant="primary" class="w-full">
                Login
            </x-button>
        </form>
    </div>

    @if (session('lockout_seconds'))
        <script>
            window.__initialLockoutSeconds = {{ (int) session('lockout_seconds') }};
        </script>
    @endif
</body>
</html>