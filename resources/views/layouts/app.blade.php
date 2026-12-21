<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Pengajuan Surat Akademik')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50">

    @php
        $isAdmin = auth()->user()->role === 'admin';
    @endphp

    @if ($isAdmin)

        {{-- Sidebar desktop --}}
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-60
                      border-r border-slate-200 bg-white lg:block">

            @include('partials.navbar')

        </aside>

        {{-- Header mobile --}}
        <header class="flex items-center gap-4 border-b border-slate-200
                       bg-white px-5 py-4 lg:hidden">

            <button
                type="button"
                popovertarget="admin-sidebar"
                aria-label="Buka menu"
                class="cursor-pointer text-slate-600 hover:text-teal-600"
            >
                <svg class="size-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round"
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <span class="font-semibold text-slate-800">
                Surat Akademik
            </span>

        </header>

        {{-- Sidebar mobile --}}
        <aside
            id="admin-sidebar"
            popover="auto"
            class="
                fixed inset-y-0 left-0 m-0
                h-dvh w-60 max-w-[85vw]
                border-0 bg-white p-0 text-slate-800
                lg:hidden

                -translate-x-full
                open:translate-x-0
                starting:open:-translate-x-full

                transition-[translate,display,overlay]
                transition-discrete duration-250 ease-out

                backdrop:bg-slate-900/0
                open:backdrop:bg-slate-900/40
                starting:open:backdrop:bg-slate-900/0

                backdrop:transition-[background-color,display,overlay]
                backdrop:transition-discrete
                backdrop:duration-250
                backdrop:ease-out

                motion-reduce:transition-none
                motion-reduce:backdrop:transition-none
            "
        >
            @include('partials.navbar')
        </aside>

    @else

        {{-- Navbar mahasiswa --}}
        @include('partials.navbar')

    @endif

    <main @class([
        'min-h-screen overflow-x-auto p-4 sm:p-6 lg:ml-60 lg:p-8' => $isAdmin,
        'max-w-4xl mx-auto p-8' => !$isAdmin,
    ])>

        @yield('content')

    </main>

    @stack('scripts')

</body>
</html>