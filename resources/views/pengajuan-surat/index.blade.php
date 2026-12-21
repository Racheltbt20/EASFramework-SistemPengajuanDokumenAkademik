@extends('layouts.app')

@section('title', 'Pengajuan Surat')

@php
    $isAdmin = auth()->user()->role === 'admin';
@endphp

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3 mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">{{ $isAdmin ? 'Pengajuan Surat' : 'Pengajuan Surat Saya' }}</h1>
        @if ($isAdmin)
            <a id="btn-export" href="{{ route('pengajuan-surat.export') }}" class="flex items-center gap-2 shrink-0 bg-teal-700 hover:bg-teal-800 text-white rounded-md px-4 py-2.5 text-sm font-medium transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 16v4h16v-4"/>
                </svg>
                Export XLSX
            </a>
        @else
            <x-button type="button" id="btn-tambah" variant="primary">+ Ajukan Surat</x-button>
        @endif
    </div>
    <div id="alert-container"></div>

    <div id="pengajuan-list" data-role="{{ auth()->user()->role }}" data-url="{{ route('pengajuan-surat.index') }}"
         data-store-url="{{ route('pengajuan-surat.store') }}" data-status-url="{{ route('pengajuan-surat.update-status', ':id') }}"
         data-download-url="{{ route('pengajuan-surat.download', ':id') }}">

        {{-- Search dan filter --}}
        <form id="search-form" class="flex flex-wrap items-center gap-2 mb-5 text-sm">
            <input type="text" id="search-input" placeholder="Cari nama atau NPM..." class="w-full sm:w-72 h-10 px-3 border border-slate-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
            <button type="submit" class="h-10 px-5 rounded-md bg-slate-800 hover:bg-slate-700 text-white font-medium cursor-pointer transition">Cari</button>
            <button type="button" id="search-reset" class="h-10 px-4 rounded-md border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer transition">Reset</button>
            @if ($isAdmin)
                <select id="status-filter" class="select-surat ml-auto w-40">
                    <option value="">Semua Status</option>
                    <option value="diajukan">Diajukan</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="w-full text-left text-sm text-slate-700 {{ $isAdmin ? 'table-fixed' : '' }}">
                <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-600">
                    <tr>
                        @if ($isAdmin)
                            <th class="px-3 py-3.5 font-semibold">Mahasiswa</th>
                            <th class="hidden md:table-cell px-3 py-3.5 font-semibold">Jenis Surat</th>
                            <th class="sort-th hidden md:table-cell w-36 px-3 py-3.5 font-semibold cursor-pointer" data-column="created_at">Tanggal <span class="sort-icon"></span></th>
                            <th class="sort-th w-21 md:w-28 py-3.5 font-semibold cursor-pointer" data-column="status">Status <span class="sort-icon"></span></th>
                        @else
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Jenis Surat</th>
                            <th class="px-4 py-3">Keperluan</th>
                            <x-sort-header column="status" label="Status" />
                            <x-sort-header column="created_at" label="Tanggal Diajukan" />
                        @endif
                        <th class="w-21 md:w-28 py-3.5 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pengajuan-rows">
                    <tr><td colspan="{{ $isAdmin ? 5 : 6 }}" class="py-8 text-center text-slate-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
            <div id="pagination-info"></div>
            <div class="flex items-center gap-2">
                <button type="button" id="page-prev" class="size-9 rounded-md border border-slate-300 bg-white hover:bg-slate-100 cursor-pointer disabled:opacity-40">&lsaquo;</button>
                <input type="text" id="page-input" inputmode="numeric" pattern="[0-9]*" aria-label="Nomor halaman" class="w-16 h-9 rounded-md border border-slate-300 bg-white text-center text-sm text-slate-700 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15">
                <span>dari <span id="page-total">1</span></span>
                <button type="button" id="page-next" class="size-9 rounded-md border border-slate-300 bg-white hover:bg-slate-100 cursor-pointer disabled:opacity-40">&rsaquo;</button>
            </div>
        </div>
    </div>

    @unless ($isAdmin)
        {{-- Modal: Mahasiswa ajukan surat baru --}}
        <div id="pengajuan-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold text-slate-800">Ajukan Surat</h2>
                    <button type="button" id="pengajuan-modal-close" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
                </div>

                <form id="pengajuan-form">
                    <div class="mb-4">
                        <label for="jenis_surat_id" class="block text-base font-medium mb-2 text-slate-700">Jenis Surat</label>
                        <select id="jenis_surat_id" name="jenis_surat_id" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-teal-500">
                            <option value="" disabled selected>Pilih Jenis Surat</option>
                            @foreach ($jenisSuratList as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama }}</option>
                            @endforeach
                        </select>
                        <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="jenis_surat_id"></p>
                    </div>

                    <div class="mb-4">
                        <label for="keperluan" class="block text-base font-medium mb-2 text-slate-700">Keperluan</label>
                        <textarea id="keperluan" name="keperluan" rows="4" placeholder="Jelaskan keperluan pengajuan surat ini..." class="w-full border border-slate-300 rounded-xl px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                        <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="keperluan"></p>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
                        <x-button type="button" id="pengajuan-modal-cancel" variant="secondary">Batal</x-button>
                        <x-button type="submit" variant="primary">Kirim Pengajuan</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

@endsection