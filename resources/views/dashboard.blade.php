@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h1 class="text-2xl font-bold text-slate-800 mb-6">
        Selamat Datang, {{ auth()->user()->name }}
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.42A12.083 12.083 0 0112 21a12.083 12.083 0 01-6.16-10.42L12 14z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Mahasiswa</p>
                <p class="text-3xl font-bold text-slate-800">{{ $totalMahasiswa }}</p>
            </div>
        </div>

        <a href="{{ route('students.index', ['action' => 'create']) }}"
        class="group bg-teal-600 hover:bg-teal-700 transition rounded-2xl shadow p-6 flex items-center gap-4 text-white">
            <div class="w-12 h-12 rounded-xl bg-white/15 group-hover:bg-white/25 transition flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </div>
            <div>
                <p class="text-lg font-semibold">Tambah Mahasiswa</p>
                <p class="text-sm text-teal-100">Input data mahasiswa baru</p>
            </div>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold text-slate-800 mb-4">Statistik Mahasiswa Berdasarkan Jurusan</h2>
        <canvas
            id="chartJurusan"
            height="100"
            data-labels='@json($perJurusan->pluck("jurusan"))'
            data-values='@json($perJurusan->pluck("total"))'
        ></canvas>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold text-slate-800 mb-4">Statistik Mahasiswa Berdasarkan Angkatan</h2>
        <canvas
            id="chartAngkatan"
            height="100"
            data-labels='@json($perAngkatan->pluck("angkatan"))'
            data-values='@json($perAngkatan->pluck("total"))'
        ></canvas>
    </div>

@endsection

@push('scripts')
    @vite(['resources/js/dashboard.js'])
@endpush