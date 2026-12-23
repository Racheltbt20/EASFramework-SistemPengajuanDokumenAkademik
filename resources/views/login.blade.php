<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | Surat Akademik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800">
    <main class="grid lg:grid-cols-2 min-h-screen">
        {{-- Ilustrasi --}}
        <div class="hidden lg:flex flex-col items-center justify-center bg-teal-50/70 px-16">
            @include('partials.ilustrasi-surat')
            <h2 class="mt-8 text-2xl font-bold tracking-tight">Sistem Pengajuan Surat Akademik</h2>
        </div>

        {{-- Form login --}}
        <div class="relative flex items-center justify-center px-6 py-24">
            <a href="{{ route('beranda') }}" class="absolute top-8 left-6 sm:left-10 flex items-center gap-2 text-sm text-slate-500 hover:text-teal-700 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Beranda
            </a>

            <div class="w-full max-w-sm">
                <h1 class="text-3xl font-bold tracking-tight">Masuk</h1>
                <p class="mt-2 mb-8 text-sm text-slate-500">Silakan masuk menggunakan akun yang terdaftar.</p>

                <div id="login-alert-container" aria-live="polite">
                    @if ($errors->any())
                        <x-alert type="error">{{ $errors->first() }}</x-alert>
                    @endif
                    @if (session('lockout_seconds'))
                        <x-alert type="warning">
                            Terlalu banyak percobaan login. Coba lagi dalam {{ session('lockout_seconds') }} detik.
                        </x-alert>
                    @endif
                </div>

                <form id="login-form" action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                    @csrf
                    <x-form-field label="Email" name="email" type="email" placeholder="Masukkan email" autocomplete="username" :show-error="false" required />
                    <x-form-field label="Password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" :show-error="false" required />
                    <button id="login-btn" type="submit" class="w-full mt-2 py-3 bg-teal-700 enabled:hover:bg-teal-800 text-white font-semibold rounded-lg transition enabled:cursor-pointer disabled:cursor-not-allowed">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </main>

    @if (session('lockout_seconds'))
        <script>
            window.__initialLockoutSeconds = {{ (int) session('lockout_seconds') }};
        </script>
    @endif
</body>
</html>