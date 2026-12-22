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
@include('partials.navbar')

<main>
    @guest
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
            @include('partials.ilustrasi-surat')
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

    @else
        <section class="max-w-6xl mx-auto px-5 sm:px-8 py-12 md:py-16 min-h-[75vh]">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div>
                    <p class="text-slate-500 mb-2">Selamat datang,</p>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                        {{ $student?->nama ?? auth()->user()->name }}
                    </h1>
                    @if ($student)
                        <p class="mt-2 text-sm text-slate-500">
                            {{ $student->npm }} &nbsp;·&nbsp; {{ $student->jurusan }}
                        </p>
                    @endif
                </div>
                <a href="{{ $ajukan }}" class="inline-flex items-center gap-2 px-5 py-3 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold rounded-lg transition">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    Ajukan Surat
                </a>
            </div>

            <div class="mt-14">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 class="text-lg font-bold">Pengajuan Terbaru</h2>
                    <a href="{{ $riwayat }}" class="text-sm font-medium text-teal-700 hover:underline">Lihat Semua</a>
                </div>

                <div class="border-y border-slate-200 divide-y divide-slate-100">
                    @forelse ($pengajuanTerbaru as $p)
                        <div class="flex items-center justify-between gap-4 py-5">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $p->jenisSurat?->nama ?? 'Jenis surat tidak tersedia' }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $p->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}
                                </p>
                            </div>
                            <span @class([
                                'text-sm font-semibold shrink-0',
                                'text-amber-700' => $p->status === 'diajukan',
                                'text-teal-700' => $p->status === 'disetujui',
                                'text-rose-600' => $p->status === 'ditolak',
                            ])>
                                {{ ucfirst($p->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="py-14 text-center text-sm text-slate-500">
                            Kamu belum pernah mengajukan surat.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>
    @endguest

</main>

<footer class="border-t border-slate-200">
    <p class="max-w-6xl mx-auto px-5 sm:px-8 py-6 text-sm text-slate-500">
        &copy; {{ now()->year }} Sistem Pengajuan Surat Akademik
    </p>
</footer>
</body>
</html>