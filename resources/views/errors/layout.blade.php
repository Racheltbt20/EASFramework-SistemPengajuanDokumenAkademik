<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-2xl shadow text-center max-w-md">
        <p class="text-5xl font-bold text-slate-800 mb-2">@yield('code')</p>
        <h1 class="text-xl font-semibold mb-2 text-slate-800">@yield('title')</h1>
        <p class="text-slate-500 mb-6">@yield('message')</p>
        <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-medium transition bg-teal-600 text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>