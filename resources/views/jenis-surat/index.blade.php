@extends('layouts.app')

@section('title', 'Jenis Surat')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Jenis Surat</h1>
        <x-button type="button" id="btn-tambah" variant="primary">
            + Tambah Jenis Surat
        </x-button>
    </div>

    <div id="alert-container"></div>

    <div
        id="jenis-surat-list"
        data-url="{{ route('jenis-surat.index') }}"
        data-store-url="{{ route('jenis-surat.store') }}"
        data-update-url="{{ route('jenis-surat.update', ':id') }}"
        data-delete-url="{{ route('jenis-surat.destroy', ':id') }}"
    >
        @include('partials.search-bar')

        <table class="w-full bg-white rounded-2xl shadow overflow-hidden">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">No</th>
                    <x-sort-header column="nama" label="Nama" />
                    <x-sort-header column="kode" label="Kode" />
                    <th class="px-4 py-2 text-left">Pernyataan</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="jenis-surat-rows">
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-slate-500">Memuat data...</td>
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

    <div id="jenis-surat-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 id="jenis-surat-modal-title" class="text-lg font-bold text-slate-800">Tambah Jenis Surat</h2>
                <button type="button" id="jenis-surat-modal-close" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
            </div>

            <form id="jenis-surat-form">
                <input type="hidden" id="jenis-surat-id" name="id">

                <div class="mb-4">
                    <x-form-field label="Nama Surat" name="nama" :show-error="false" placeholder="Surat Keterangan Aktif Kuliah" />
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="nama"></p>
                </div>

                <div class="mb-4">
                    <x-form-field label="Kode" name="kode" :show-error="false" placeholder="aktif-kuliah" />
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="kode"></p>
                </div>

                <div class="mb-4">
                    <label for="pernyataan" class="block text-base font-medium mb-2 text-slate-700">Pernyataan</label>
                    <textarea id="pernyataan" name="pernyataan" rows="4" placeholder="adalah benar mahasiswa aktif pada ... Surat ini diajukan untuk keperluan:" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-base focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="pernyataan"></p>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <x-button type="button" id="jenis-surat-modal-cancel" variant="secondary">Batal</x-button>
                    <x-button type="submit" variant="primary">Simpan</x-button>
                </div>
            </form>
        </div>
    </div>

    <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
            <h2 class="text-lg font-bold text-slate-800 mb-2">Hapus Jenis Surat?</h2>
            <p class="text-slate-500 mb-6">Yakin ingin menghapus jenis surat ini? Pengajuan yang sudah ada tidak akan terhapus.</p>
            <div class="flex justify-center gap-2">
                <x-button type="button" id="confirm-cancel" variant="secondary">Batal</x-button>
                <x-button type="button" id="confirm-delete" variant="danger">Hapus</x-button>
            </div>
        </div>
    </div>

@endsection