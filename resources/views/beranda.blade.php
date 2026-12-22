<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pengajuan Surat Akademik</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-slate-800">
@php
    $ajukan = route('pengajuan-surat.index', ['action' => 'create']);
    $riwayat = route('pengajuan-surat.index');
    $alur = [
        'Masuk' => 'Gunakan akun mahasiswa yang telah diberikan oleh admin.',
        'Ajukan Surat' => 'Pilih jenis surat dan isi keperluan pengajuan.',
        'Verifikasi' => 'Admin akan memeriksa pengajuan surat kamu.',
        'Unduh Surat' => 'Surat yang disetujui dapat diunduh dalam format PDF.',
    ];
@endphp

{{-- Navbar --}}
<header class="sticky top-0 z-30 bg-white border-b border-slate-100">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-4 flex flex-wrap items-center justify-between">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
            <div class="w-9 h-9 bg-teal-600 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h5"/>
                </svg>
            </div>
            <span class="text-lg font-bold tracking-tight">Surat Akademik</span>
        </a>
        <a href="{{ route('login') }}" class="ml-auto md:ml-0 md:order-last px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold rounded-lg transition">
            Masuk
        </a>
        <button type="button" aria-label="Menu navigasi" aria-controls="menu" aria-expanded="false" class="peer md:hidden ml-3 p-1.5 text-slate-600" onclick="this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') === 'false')">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <nav id="menu" class="invisible grid w-full grid-rows-[0fr] transition-all duration-300 peer-aria-expanded:visible peer-aria-expanded:grid-rows-[1fr] md:visible md:block md:w-auto">
            <div class="min-h-0 overflow-hidden md:flex md:items-center md:gap-9 text-sm font-medium text-slate-600">
                <a href="{{ route('beranda') }}" class="block py-3 text-teal-700 font-semibold" aria-current="page">Beranda</a>
                <a href="{{ $ajukan }}" class="block py-3 hover:text-teal-700 transition">Ajukan Surat</a>
                <a href="{{ $riwayat }}" class="block py-3 hover:text-teal-700 transition">Riwayat Pengajuan</a>
            </div>
        </nav>
    </div>
</header>

<main>
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute -z-10 inset-y-0 left-0 w-3/5 bg-teal-50/60 rounded-br-[85%]"></div>
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-16 md:py-24 md:min-h-[72vh] grid md:grid-cols-2 items-center gap-10">
            <div>
                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-bold tracking-tight leading-[1.18] text-slate-900">
                    Sistem Pengajuan<br>
                    <span class="text-teal-700">Surat Akademik</span>
                </h1>
                <p class="mt-5 max-w-md text-base lg:text-lg text-slate-600 leading-relaxed">
                    Ajukan surat akademik, pantau status pengajuan, dan unduh surat yang telah disetujui secara online.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ $ajukan }}" class="px-6 py-3 bg-teal-700 hover:bg-teal-800 text-white rounded-lg text-sm font-semibold transition">
                        Ajukan Surat
                    </a>
                    <a href="{{ $riwayat }}" class="px-6 py-3 border border-slate-300 hover:border-teal-600 hover:text-teal-700 rounded-lg text-sm font-semibold transition">
                        Lihat Riwayat
                    </a>
                </div>
            </div>

            {{-- Ilustrasi --}}
            <svg viewBox="0 0 520 390" class="w-full max-w-xs md:max-w-lg mx-auto" aria-hidden="true">
                <path d="M66 186C47 87 137 15 241 33S443 8 478 128S444 330 319 352S88 302 66 186Z" fill="#e6f7f4"/>
                <ellipse cx="262" cy="337" rx="204" ry="17" fill="#cce9e5"/>
                <circle cx="98" cy="86" r="12" fill="#fbbf24"/>
                <circle cx="466" cy="246" r="7" fill="#5eead4"/>
                <path d="M444 65v26M431 78h26M51 165v18M42 174h18" stroke="#14b8a6" stroke-width="5" stroke-linecap="round"/>
                <rect x="97" y="93" width="332" height="215" rx="16" fill="#243b53"/>
                <rect x="110" y="106" width="306" height="188" rx="7" fill="#f8fafc"/>
                <path d="M117 106H409Q416 106 416 113V133H110V113Q110 106 117 106Z" fill="#99e3d9"/>
                <g fill="#0f766e">
                    <circle cx="125" cy="119" r="3"/><circle cx="136" cy="119" r="3"/><circle cx="147" cy="119" r="3"/>
                </g>
                <path d="M133 159h71M133 178h102M133 197h84" stroke="#cbd5e1" stroke-width="8" stroke-linecap="round"/>
                <path d="M73 305H453L439 321H87Z" fill="#94a3b8"/>
                <path d="M73 305H453V309Q453 316 445 316H81Q73 316 73 309Z" fill="#475569"/>
                <g transform="rotate(7 330 165)">
                    <path d="M244 42H378L422 86V272H244Z" fill="#b9dcd7"/>
                    <path d="M237 35H371L415 79V265H237Z" fill="white" stroke="#cbdedc" stroke-width="2"/>
                    <path d="M371 35V79H415Z" fill="#99e3d9"/>
                    <path d="M264 83h67" stroke="#0f766e" stroke-width="11" stroke-linecap="round"/>
                    <path d="M264 116h124M264 136h124M264 156h94M264 176h109" stroke="#d5e1e6" stroke-width="7" stroke-linecap="round"/>
                    <path d="M267 227q36-48 22-9t25-7q-7 23 27 5" fill="none" stroke="#0f766e" stroke-width="3" stroke-linecap="round"/>
                </g>
                <g transform="rotate(-7 137 268)">
                    <rect x="53" y="218" width="168" height="110" rx="9" fill="#0f766e"/>
                    <path d="M53 226L137 283L221 226V318Q221 328 211 328H63Q53 328 53 318Z" fill="#14b8a6"/>
                    <path d="M53 319L119 269L137 283L155 269L221 319Q221 328 211 328H63Q53 328 53 319Z" fill="#2dd4bf"/>
                    <path d="M53 226Q53 218 63 218H211Q221 218 221 226L137 282Z" fill="#5eead4"/>
                </g>
                <circle cx="388" cy="257" r="43" fill="white"/>
                <circle cx="388" cy="257" r="37" fill="#0f766e"/>
                <path d="M371 256l12 12 23-25" fill="none" stroke="white" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    {{-- Alur pengajuan --}}
    <section class="max-w-6xl mx-auto px-5 sm:px-8 py-16 md:py-20">
        <h2 class="text-2xl font-bold tracking-tight">Alur Pengajuan Surat</h2>
        <ol class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($alur as $judul => $deskripsi)
                <li>
                    <div class="flex items-center gap-4 mb-4">
                        <span class="text-2xl font-bold text-teal-700">0{{ $loop->iteration }}</span>
                        @unless ($loop->last)
                            <div class="hidden lg:block flex-1 h-px bg-slate-200"></div>
                        @endunless
                    </div>
                    <h3 class="font-semibold text-slate-800">{{ $judul }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $deskripsi }}</p>
                </li>
            @endforeach
        </ol>
    </section>
</main>

<footer class="border-t border-slate-200">
    <p class="max-w-6xl mx-auto px-5 sm:px-8 py-6 text-sm text-slate-500">
        &copy; {{ now()->year }} Sistem Pengajuan Surat Akademik
    </p>
</footer>
</body>
</html>