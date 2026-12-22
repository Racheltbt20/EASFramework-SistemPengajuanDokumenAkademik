@if (auth()->user()?->role === 'admin')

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
    @php
        $user = auth()->user();
        $home = route($user ? 'dashboard' : 'beranda');
        $menu = [
            'Beranda' => $home,
            'Ajukan Surat' => route('pengajuan-surat.create'),
            'Riwayat Pengajuan' => route('pengajuan-surat.riwayat'),
        ];
        $aktif = match (request()->route()->getName()) {
            'pengajuan-surat.create' => 'Ajukan Surat',
            'pengajuan-surat.riwayat' => 'Riwayat Pengajuan',
            default => 'Beranda',
        };
    @endphp

    <header class="sticky top-0 z-30 bg-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-4 flex flex-wrap items-center justify-between">
            <a href="{{ $home }}" class="flex items-center gap-2.5">
                <div class="size-9 bg-teal-600 rounded-lg flex items-center justify-center">
                    <svg class="size-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h5"/>
                    </svg>
                </div>
                <span class="text-lg font-bold tracking-tight">Surat Akademik</span>
            </a>

            @guest
                <a href="{{ route('login', ['langsung' => 1]) }}" class="ml-auto md:ml-0 md:order-last px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold rounded-lg transition">
                    Masuk
                </a>
            @else
                <details class="relative ml-auto md:ml-0 md:order-last group">
                    <summary class="flex items-center gap-2 cursor-pointer list-none text-sm font-medium text-slate-700">
                        <span class="size-9 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center font-semibold">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <span class="hidden lg:block max-w-36 truncate">{{ $user->name }}</span>
                        <svg class="size-4 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                        </svg>
                    </summary>
                    <div class="absolute right-0 mt-3 w-56 bg-white border border-slate-200 rounded-lg shadow-md text-sm">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="font-semibold truncate">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500 truncate mt-1">{{ $user->email }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-rose-600 hover:bg-rose-50 cursor-pointer transition">Logout</button>
                        </form>
                    </div>
                </details>
            @endguest

            <button type="button" aria-label="Menu navigasi" aria-controls="menu" aria-expanded="false" class="peer md:hidden ml-3 p-1.5 text-slate-600" onclick="this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') === 'false')">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <nav id="menu" class="invisible grid w-full grid-rows-[0fr] transition-all duration-300 peer-aria-expanded:visible peer-aria-expanded:grid-rows-[1fr] md:visible md:block md:w-auto">
                <div class="min-h-0 overflow-hidden md:flex md:items-center md:gap-8 text-sm font-medium">
                    @foreach ($menu as $label => $url)
                        <a href="{{ $url }}" class="block py-3 transition {{ $aktif === $label ? 'text-teal-700 font-semibold' : 'text-slate-600 hover:text-teal-700' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </nav>
        </div>
    </header>
@endif