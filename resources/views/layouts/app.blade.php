<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Data Mahasiswa')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen">

    @include('partials.navbar')

    <div class="max-w-4xl mx-auto p-8">
        @yield('content')
    </div>

    @stack('scripts')

</body>
</html>