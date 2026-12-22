@extends('layouts.app')

@section('title', 'Pengajuan Surat')

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3 mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Pengajuan Surat</h1>
        <a id="btn-export" href="{{ route('pengajuan-surat.export') }}" class="flex items-center gap-2 shrink-0 bg-teal-700 hover:bg-teal-800 text-white rounded-md px-4 py-2.5 text-sm font-medium transition">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 16v4h16v-4"/>
            </svg>
            Export XLSX
        </a>
    </div>
    <div id="alert-container"></div>

    <div id="pengajuan-list" data-url="{{ route('pengajuan-surat.index') }}"
         data-status-url="{{ route('pengajuan-surat.update-status', ':id') }}"
         data-download-url="{{ route('pengajuan-surat.download', ':id') }}">

        {{-- Search dan filter --}}
        <form id="search-form" class="flex flex-wrap items-center gap-2 mb-5 text-sm">
            <input type="text" id="search-input" placeholder="Cari nama atau NPM..." class="w-full sm:w-72 h-10 px-3 border border-slate-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
            <button type="submit" class="h-10 px-5 rounded-md bg-slate-800 hover:bg-slate-700 text-white font-medium cursor-pointer transition">Cari</button>
            <button type="button" id="search-reset" class="h-10 px-4 rounded-md border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer transition">Reset</button>
            <select id="status-filter" class="select-surat ml-auto w-40">
                <option value="">Semua Status</option>
                <option value="diajukan">Diajukan</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="w-full text-left text-sm text-slate-700 table-fixed">
                <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-3 py-3.5 font-semibold">Mahasiswa</th>
                        <th class="hidden md:table-cell px-3 py-3.5 font-semibold">Jenis Surat</th>
                        <th class="sort-th hidden md:table-cell w-36 px-3 py-3.5 font-semibold cursor-pointer" data-column="created_at">Tanggal <span class="sort-icon"></span></th>
                        <th class="sort-th w-21 md:w-28 py-3.5 font-semibold cursor-pointer" data-column="status">Status <span class="sort-icon"></span></th>
                        <th class="w-21 md:w-28 py-3.5 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pengajuan-rows">
                    <tr><td colspan="5" class="py-8 text-center text-slate-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @include('partials.pagination')
    </div>

@endsection