<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Pengajuan Surat Akademik')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-slate-800 {{ auth()->user()->role === 'admin' ? 'bg-slate-50' : 'bg-white' }}">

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
        'max-w-6xl mx-auto px-5 sm:px-8 py-10 md:py-12' => !$isAdmin,
    ])>

        @yield('content')

    </main>

    @if ($isAdmin && request()->routeIs('pengajuan-surat.index'))

        {{-- Modal: Admin proses pengajuan --}}
        <div id="proses-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90dvh] overflow-y-auto p-5 sm:p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold text-slate-800">Proses Pengajuan</h2>
                    <button type="button" id="proses-modal-close" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
                </div>

                <div class="mb-4 bg-slate-50 rounded-xl p-4 text-sm">
                    <p><span class="font-medium">Mahasiswa:</span> <span id="proses-nama"></span> (<span id="proses-npm"></span>)</p>
                    <p><span class="font-medium">Jenis Surat:</span> <span id="proses-jenis"></span></p>
                    <p class="mt-1"><span class="font-medium">Keperluan:</span> <span id="proses-keperluan"></span></p>
                </div>

                <div id="proses-detail">
                    <p class="text-sm font-semibold text-slate-700">Catatan Admin</p>
                    <p id="detail-catatan" class="mt-1 text-sm text-slate-600 whitespace-pre-wrap wrap-anywhere"></p>
                    <a id="detail-pdf" class="mt-5 block rounded-md bg-teal-700 hover:bg-teal-800 px-4 py-2.5 text-center text-sm font-medium text-white transition">Unduh PDF</a>
                </div>

                <form id="proses-form">
                    <input type="hidden" id="proses-id">

                    <p id="proses-error" role="alert" class="mb-4 text-sm text-rose-600 empty:hidden"></p>

                    <div class="mb-4">
                        <label for="proses-status" class="block text-base font-medium mb-2 text-slate-700">Status</label>
                        <select id="proses-status" name="status" required class="select-surat w-full">
                            <option value="" disabled selected hidden>Pilih keputusan</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="catatan_admin" class="block text-base font-medium mb-2 text-slate-700">Catatan (opsional)</label>
                        <textarea id="catatan_admin" name="catatan_admin" maxlength="250" placeholder="Masukkan catatan..." class="w-full h-24 resize-none overflow-y-auto rounded-md border border-slate-300 px-3 py-2.5 text-sm leading-6 text-slate-700 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15"></textarea>
                        <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="catatan_admin"></p>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <x-button type="button" id="proses-modal-cancel" variant="secondary">Batal</x-button>
                        <x-button type="submit" variant="primary">Simpan</x-button>
                    </div>
                </form>
            </div>
        </div>

    @endif

    @stack('scripts')

</body>
</html>