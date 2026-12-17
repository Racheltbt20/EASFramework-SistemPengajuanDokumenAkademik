@extends('layouts.app')

@section('title', 'Pengajuan Surat')

@php
    $isAdmin = auth()->user()->role === 'admin';
@endphp

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            {{ $isAdmin ? 'Pengajuan Surat Mahasiswa' : 'Pengajuan Surat Saya' }}
        </h1>

        @if ($isAdmin)
            <a id="btn-export" href="{{ route('pengajuan-surat.export') }}" class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 transition text-white px-4 py-2 rounded-xl text-sm font-medium">
                Export XLSX
            </a>
        @else
            <x-button type="button" id="btn-tambah" variant="primary">
                + Ajukan Surat
            </x-button>
        @endif
    </div>

    <div id="alert-container"></div>

    <div
        id="pengajuan-list"
        data-role="{{ auth()->user()->role }}"
        data-url="{{ route('pengajuan-surat.index') }}"
        data-store-url="{{ route('pengajuan-surat.store') }}"
        data-status-url="{{ route('pengajuan-surat.update-status', ':id') }}"
        data-download-url="{{ route('pengajuan-surat.download', ':id') }}"
    >
        <form id="search-form" class="mb-4 flex gap-2 flex-wrap items-center">
            <input
                type="text"
                id="search-input"
                placeholder="Cari nama atau NPM..."
                class="flex-1 border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
            >

            <x-button type="submit" variant="primary">Cari</x-button>
            <x-button type="button" id="search-reset" variant="secondary" class="hidden">Reset</x-button>

            @if ($isAdmin)
                <select id="status-filter" class="border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">Semua Status</option>
                    <option value="diajukan">Diajukan</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            @endif
        </form>

        <table class="w-full bg-white rounded-2xl shadow overflow-hidden">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">No</th>
                    @if ($isAdmin)
                        <th class="px-4 py-2 text-left">Mahasiswa</th>
                    @endif
                    <th class="px-4 py-2 text-left">Jenis Surat</th>
                    <th class="px-4 py-2 text-left">Keperluan</th>
                    <x-sort-header column="status" label="Status" />
                    <x-sort-header column="created_at" label="Tanggal Diajukan" />
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="pengajuan-rows">
                <tr>
                    <td colspan="{{ $isAdmin ? 6 : 5 }}" class="px-4 py-4 text-center text-slate-500">Memuat data...</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
            <div id="pagination-info"></div>
            <div class="flex items-center gap-1">
                <button type="button" id="page-prev" class="px-2 py-1 rounded-lg border border-slate-300 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed">&lsaquo;</button>
                <input type="number" id="page-input" min="1" class="w-14 text-center border border-slate-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-teal-500">
                <span>dari <span id="page-total">1</span></span>
                <button type="button" id="page-next" class="px-2 py-1 rounded-lg border border-slate-300 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed">&rsaquo;</button>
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
    @else
        {{-- Modal: Admin proses pengajuan --}}
        <div id="proses-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold text-slate-800">Proses Pengajuan</h2>
                    <button type="button" id="proses-modal-close" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
                </div>

                <div class="mb-4 bg-slate-50 rounded-xl p-4 text-sm">
                    <p><span class="font-medium">Mahasiswa:</span> <span id="proses-nama"></span> (<span id="proses-npm"></span>)</p>
                    <p><span class="font-medium">Jenis Surat:</span> <span id="proses-jenis"></span></p>
                    <p class="mt-1"><span class="font-medium">Keperluan:</span> <span id="proses-keperluan"></span></p>
                </div>

                <form id="proses-form">
                    <input type="hidden" id="proses-id">

                    <div class="mb-4">
                        <label for="proses-status" class="block text-base font-medium mb-2 text-slate-700">Status</label>
                        <select id="proses-status" name="status" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-teal-500">
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="catatan_admin" class="block text-base font-medium mb-2 text-slate-700">Catatan (opsional)</label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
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

@endsection