@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h1 class="text-2xl font-bold text-slate-800 mb-6">
        Selamat Datang, {{ auth()->user()->name }}
    </h1>

    @if (auth()->user()->role === 'admin')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-slate-500">Total Mahasiswa</p>
                <p class="text-3xl font-bold text-slate-800">{{ $totalMahasiswa }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-6">
                <p class="text-sm text-slate-500">Total Pengajuan Surat</p>
                <p class="text-3xl font-bold text-slate-800">{{ $totalPengajuan }}</p>
            </div>
            <a href="{{ route('pengajuan-surat.index') }}" class="bg-amber-500 hover:bg-amber-600 transition rounded-2xl shadow p-6 text-white">
                <p class="text-sm text-amber-100">Perlu Diproses</p>
                <p class="text-3xl font-bold">{{ $pengajuanPending }}</p>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <a href="{{ route('students.index', ['action' => 'create']) }}" class="bg-teal-600 hover:bg-teal-700 transition rounded-2xl shadow p-6 text-white">
                <p class="text-lg font-semibold">Tambah Mahasiswa</p>
                <p class="text-sm text-teal-100">Input data mahasiswa baru</p>
            </a>
            <a href="{{ route('jenis-surat.index') }}" class="bg-slate-700 hover:bg-slate-800 transition rounded-2xl shadow p-6 text-white">
                <p class="text-lg font-semibold">Kelola Jenis Surat</p>
                <p class="text-sm text-slate-300">Atur jenis surat yang tersedia</p>
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Statistik Mahasiswa Berdasarkan Jurusan</h2>
            <canvas id="chartJurusan" height="100"
                data-labels='@json($perJurusan->pluck("jurusan"))'
                data-values='@json($perJurusan->pluck("total"))'></canvas>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Statistik Mahasiswa Berdasarkan Angkatan</h2>
            <canvas id="chartAngkatan" height="100"
                data-labels='@json($perAngkatan->pluck("angkatan"))'
                data-values='@json($perAngkatan->pluck("total"))'></canvas>
        </div>

    @else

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

@if (auth()->user()->role === 'admin')
    @push('scripts')
        @vite(['resources/js/dashboard.js'])
    @endpush
@endif