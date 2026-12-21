@if (auth()->user()->role === 'admin')

    {{-- SIDEBAR ADMIN --}}
    @php
        $menuGroups = [
            'Menu' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                    'icon' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
                ],
                [
                    'label' => 'Pengajuan Surat',
                    'route' => 'pengajuan-surat.index',
                    'active' => 'pengajuan-surat.*',
                    'icon' => 'M3 5h18v14H3z M3 6l9 7 9-7',
                ],
            ],

            'Master Data' => [
                [
                    'label' => 'Data Mahasiswa',
                    'route' => 'students.index',
                    'active' => 'students.*',
                    'icon' => 'M2 9l10-5 10 5-10 5L2 9z M6 11v5c3 3 9 3 12 0v-5 M22 9v7',
                ],
                [
                    'label' => 'Jenis Surat',
                    'route' => 'jenis-surat.index',
                    'active' => 'jenis-surat.*',
                    'icon' => 'M5 3h9l5 5v13H5z M14 3v5h5 M9 12h6 M9 16h6',
                ],
            ],
        ];
    @endphp

    <div class="flex h-full flex-col overflow-y-auto">

        {{-- Identitas aplikasi --}}
        <div class="flex items-center justify-between px-6 py-6 border-b border-slate-200">

            <a href="{{ route('dashboard') }}" class="block">
                <span class="block text-xs font-semibold uppercase
                             tracking-widest text-teal-600">
                    Sistem Pengajuan
                </span>

                <span class="mt-0.5 block text-xl font-bold
                             tracking-tight text-slate-800">
                    Surat Akademik
                </span>
            </a>

            {{-- Tombol tutup sidebar mobile --}}
            <button
                type="button"
                popovertarget="admin-sidebar"
                popovertargetaction="hide"
                aria-label="Tutup menu"
                class="cursor-pointer text-slate-400
                       hover:text-slate-700 lg:hidden"
            >
                <svg class="size-5" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round"
                          d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>

        </div>

        {{-- Navigasi --}}
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6"
            aria-label="Navigasi admin">

            @foreach ($menuGroups as $groupName => $menus)

                <div>
                    {{-- Nama kelompok menu --}}
                    <p class="px-3 mb-2 text-[11px] font-semibold
                            uppercase tracking-wider text-slate-400">
                        {{ $groupName }}
                    </p>

                    <ul class="space-y-1">

                        @foreach ($menus as $menu)

                            @php
                                $active = request()->routeIs($menu['active']);
                            @endphp

                            <li>
                                <a
                                    href="{{ route($menu['route']) }}"
                                    @if ($active) aria-current="page" @endif

                                    @class([
                                        'flex items-center gap-3 rounded-md px-3 py-2.5',
                                        'text-sm font-medium transition-colors duration-150',
                                        'bg-teal-50 text-teal-700' => $active,
                                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => !$active,
                                    ])
                                >

                                    <svg
                                        class="size-5 shrink-0"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="{{ $menu['icon'] }}" />
                                    </svg>

                                    <span>{{ $menu['label'] }}</span>

                                </a>
                            </li>

                        @endforeach

                    </ul>
                </div>

            @endforeach

        </nav>

        {{-- Profil admin --}}
        <div class="border-t border-slate-200 px-5 py-5">

            <div class="flex items-center gap-3">

                {{-- Inisial nama --}}
                <div class="flex size-10 shrink-0 items-center justify-center
                            rounded-full bg-teal-100 text-sm font-semibold
                            text-teal-700">

                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div class="min-w-0 flex-1">

                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Administrator
                    </p>

                </div>

                {{-- Logout --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        title="Logout"
                        aria-label="Logout"
                        class="flex size-8 cursor-pointer items-center
                               justify-center rounded-md text-slate-400
                               transition-colors hover:bg-rose-50
                               hover:text-rose-600"
                    >
                        <svg
                            class="size-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M10 17l5-5-5-5 M15 12H3
                                     M14 3h5a2 2 0 012 2v14a2 2 0 01-2 2h-5" />
                        </svg>
                    </button>

                </form>

            </div>

        </div>

    </div>

@else

    {{-- NAVBAR MAHASISWA --}}
    <nav class="bg-white border-b border-slate-200 shadow-sm relative">
        <div class="max-w-5xl mx-auto px-8 py-3 grid grid-cols-3 items-center">

            <span class="font-bold text-slate-800 justify-self-start">
                Sistem Pengajuan Surat Akademik
            </span>

            <div class="flex items-center gap-2 justify-self-center">

                <a href="{{ route('dashboard') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('dashboard')
                       ? 'bg-teal-50 text-teal-700'
                       : 'text-slate-600 hover:bg-slate-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('pengajuan-surat.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('pengajuan-surat.*')
                       ? 'bg-teal-50 text-teal-700'
                       : 'text-slate-600 hover:bg-slate-100' }}">
                    Ajukan Surat
                </a>

            </div>

            <div class="relative justify-self-end">

                <button
                    onclick="document.getElementById('user-menu').classList.toggle('hidden'); document.getElementById('chevron').classList.toggle('rotate-180')"
                    class="flex items-center gap-2 text-sm text-slate-700
                           hover:bg-slate-100 px-3 py-1.5 rounded-lg transition"
                >
                    <span>{{ auth()->user()->name }}</span>

                    <svg id="chevron"
                         class="w-4 h-4 transition-transform duration-200"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="user-menu"
                     class="hidden absolute right-0 mt-2 w-40 bg-white
                            border border-slate-200 rounded-xl shadow-lg
                            py-1 z-50">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm
                                       text-rose-600 hover:bg-rose-50
                                       rounded-lg transition">
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </nav>

@endif