@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    @if (auth()->user()->role === 'admin')

        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-2 mb-7">

            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Dashboard
            </h1>

            <p class="text-sm text-slate-500">
                {{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}
            </p>

        </div>

        <div>
            {{-- Statistik pengajuan --}}
            @php
                $statistik = [
                    [
                        'label' => 'Total Pengajuan',
                        'jumlah' => $totalPengajuan,
                        'warna' => 'text-slate-800',
                    ],
                    [
                        'label' => 'Belum Diproses',
                        'jumlah' => $pengajuanPending,
                        'warna' => 'text-amber-600',
                    ],
                    [
                        'label' => 'Disetujui',
                        'jumlah' => $pengajuanDisetujui,
                        'warna' => 'text-teal-600',
                    ],
                    [
                        'label' => 'Ditolak',
                        'jumlah' => $pengajuanDitolak,
                        'warna' => 'text-rose-600',
                    ],
                ];
            @endphp

            <dl class="grid grid-cols-2 gap-y-5 border-y border-slate-200
                       py-6 md:grid-cols-4 md:divide-x md:divide-slate-200">

                @foreach ($statistik as $item)

                    <div class="md:px-6 md:first:pl-0">

                        <dt class="text-sm text-slate-500">
                            {{ $item['label'] }}
                        </dt>

                        <dd class="mt-1.5 text-3xl font-semibold
                                   tracking-tight tabular-nums
                                   {{ $item['warna'] }}">

                            {{ number_format($item['jumlah'], 0, ',', '.') }}

                        </dd>

                    </div>

                @endforeach

            </dl>

            {{-- Pengajuan terbaru --}}
            <section class="mt-10">

                <div class="flex items-center justify-between gap-3 mb-4">

                    <h2 class="text-lg font-semibold text-slate-800">
                        Pengajuan yang Perlu Diproses
                    </h2>

                    <a
                        href="{{ route('pengajuan-surat.index', [
                            'status' => 'diajukan',
                            'sort' => 'created_at',
                            'direction' => 'desc',
                        ]) }}"
                        class="flex shrink-0 items-center gap-1 text-sm
                            font-medium text-teal-700 transition-colors
                            hover:text-teal-900"
                    >
                        Lihat Semua

                        <svg class="size-4" fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 5l7 7-7 7" />

                        </svg>
                    </a>

                </div>

                <div class="overflow-hidden rounded-lg border
                            border-slate-200 bg-white">

                    <table class="w-full text-left text-sm">

                        <thead class="border-b border-slate-200
                                    bg-slate-100/80 text-slate-600">

                            <tr>
                                <th class="hidden px-5 py-3 font-semibold md:table-cell">
                                    NPM
                                </th>

                                <th class="px-5 py-3 font-semibold">
                                    <span class="hidden md:inline">
                                        Nama Mahasiswa
                                    </span>

                                    <span class="md:hidden">
                                        Pengajuan
                                    </span>
                                </th>

                                <th class="hidden px-5 py-3 font-semibold md:table-cell">
                                    Jenis Surat
                                </th>

                                <th class="hidden px-5 py-3 font-semibold md:table-cell">
                                    Tanggal Diajukan
                                </th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($pengajuanMenunggu as $p)

                                @php
                                    $tanggal = $p->created_at
                                        ->copy()
                                        ->timezone('Asia/Jakarta')
                                        ->locale('id')
                                        ->translatedFormat('j M Y');
                                @endphp

                                <tr class="transition-colors hover:bg-slate-50">

                                    {{-- NPM --}}
                                    <td class="hidden px-5 py-4 text-slate-600
                                            tabular-nums md:table-cell">

                                        {{ $p->student->npm }}

                                    </td>

                                    {{-- Nama mahasiswa --}}
                                    <td class="px-5 py-4">

                                        <p class="font-medium text-slate-800">
                                            {{ $p->student->nama }}
                                        </p>

                                        {{-- Informasi tambahan khusus mobile --}}
                                        <div class="mt-1 space-y-1 md:hidden">

                                            <p class="text-xs text-slate-500">
                                                {{ $p->student->npm }}
                                            </p>

                                            <p class="text-sm text-slate-600">
                                                {{ $p->jenisSurat->nama }}
                                            </p>

                                            <p class="text-xs text-slate-400">
                                                {{ $tanggal }}
                                            </p>

                                        </div>

                                    </td>

                                    {{-- Jenis surat --}}
                                    <td class="hidden px-5 py-4 text-slate-600
                                            md:table-cell">

                                        {{ $p->jenisSurat->nama }}

                                    </td>

                                    {{-- Tanggal pengajuan --}}
                                    <td class="hidden px-5 py-4 text-slate-600
                                            whitespace-nowrap md:table-cell">

                                        {{ $tanggal }}

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4"
                                        class="px-5 py-12 text-center text-slate-500">

                                        Tidak ada pengajuan yang perlu diproses.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    @else

        <h1 class="text-2xl font-bold text-slate-800 mb-6">
            Selamat Datang, {{ auth()->user()->name }}
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-slate-500">Total Pengajuan Surat</p>
                <p class="text-3xl font-bold text-slate-800">{{ $totalPengajuan }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-slate-500">Sedang Diproses</p>
                <p class="text-3xl font-bold text-amber-600">{{ $pengajuanPending }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-slate-500">Disetujui</p>
                <p class="text-3xl font-bold text-emerald-600">{{ $pengajuanDisetujui }}</p>
            </div>
        </div>

        <a href="{{ route('pengajuan-surat.index', ['action' => 'create']) }}"
            class="group bg-teal-600 hover:bg-teal-700 transition rounded-2xl shadow p-6 flex items-center gap-4 text-white mb-6">
            <div>
                <p class="text-lg font-semibold">Ajukan Surat Baru</p>
                <p class="text-sm text-teal-100">Pilih jenis surat dan isi keperluan</p>
            </div>
        </a>

        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Pengajuan Terbaru</h2>
            @forelse ($pengajuanTerbaru as $p)
                <div class="flex justify-between items-center py-2 border-b border-slate-100 last:border-0">
                    <div>
                        <p class="font-medium text-slate-700">{{ $p->jenisSurat->nama }}</p>
                        <p class="text-sm text-slate-500">{{ $p->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full
                        @class([
                            'bg-amber-50 text-amber-700' => in_array($p->status, ['diajukan', 'diproses']),
                            'bg-emerald-50 text-emerald-700' => $p->status === 'disetujui',
                            'bg-rose-50 text-rose-700' => $p->status === 'ditolak',
                        ])">
                        {{ ucfirst($p->status) }}
                    </span>
                </div>
            @empty
                <p class="text-slate-500 text-sm">Belum ada pengajuan surat.</p>
            @endforelse
        </div>

    @endif

@endsection