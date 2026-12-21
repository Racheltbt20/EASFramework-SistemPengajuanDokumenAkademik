@extends('layouts.app')

@section('title', 'Jenis Surat')

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3 mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Jenis Surat</h1>
        <button type="button" id="btn-tambah" class="shrink-0 rounded-md bg-teal-700 hover:bg-teal-800 px-4 py-2.5 text-sm font-medium text-white cursor-pointer transition">+ Tambah Jenis Surat</button>
    </div>
    <div id="alert-container"></div>

    <div id="jenis-surat-list" data-url="{{ route('jenis-surat.index') }}" data-store-url="{{ route('jenis-surat.store') }}"
         data-update-url="{{ route('jenis-surat.update', ':id') }}" data-delete-url="{{ route('jenis-surat.destroy', ':id') }}">

        @include('partials.search-bar', ['placeholder' => 'Cari nama atau kode surat...'])

        {{-- Tabel jenis surat --}}
        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-600">
                    <tr class="hidden md:table-row">
                        <th class="w-16 px-4 py-3.5 font-semibold">No</th>
                        <x-sort-header column="nama" label="Nama Surat" />
                        <x-sort-header column="kode" label="Kode" />
                        <th class="px-4 py-3.5 text-center font-semibold">Aksi</th>
                    </tr>
                    <tr class="md:hidden">
                        <th class="px-4 py-3.5 font-semibold">Jenis Surat</th>
                        <th class="px-4 py-3.5 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody id="jenis-surat-rows" class="divide-y divide-slate-100">
                    <tr><td colspan="4" class="py-8 text-center text-slate-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        @include('partials.pagination')
    </div>

    {{-- Modal tambah dan edit --}}
    <div id="jenis-surat-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90dvh] overflow-y-auto p-5 sm:p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 id="jenis-surat-modal-title" class="text-lg font-bold text-slate-800">Tambah Jenis Surat</h2>
                <button type="button" id="jenis-surat-modal-close" class="text-slate-400 hover:text-slate-600 text-2xl leading-none cursor-pointer">&times;</button>
            </div>

            <form id="jenis-surat-form">
                <input type="hidden" id="jenis-surat-id" name="id">
                <div class="mb-4">
                    <x-form-field label="Nama Surat" name="nama" maxlength="100" :show-error="false" placeholder="Surat Keterangan Aktif Kuliah" />
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="nama"></p>
                </div>
                <div class="mb-4">
                    <x-form-field label="Kode" name="kode" maxlength="50" :show-error="false" placeholder="aktif-kuliah" />
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="kode"></p>
                </div>
                <div class="mb-4">
                    <label for="pernyataan" class="block text-base font-medium mb-2 text-slate-700">Pernyataan</label>
                    <textarea id="pernyataan" name="pernyataan" maxlength="250" placeholder="Masukkan isi pernyataan surat..." class="w-full h-24 resize-none overflow-y-auto rounded-md border border-slate-300 px-3 py-2.5 text-sm leading-6 text-slate-700 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15"></textarea>
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="pernyataan"></p>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <x-button type="button" id="jenis-surat-modal-cancel" variant="secondary">Batal</x-button>
                    <x-button type="submit" variant="primary">Simpan</x-button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-xl bg-white shadow-xl p-6 sm:p-8">
            <h2 class="text-lg font-semibold text-slate-800">Hapus Jenis Surat?</h2>

            <div class="mt-5">
                <p id="hapus-nama-surat" class="font-medium text-slate-800"></p>
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <button type="button" id="confirm-cancel" class="px-5 py-2 rounded-md border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-100 cursor-pointer transition">Batal</button>
                <button type="button" id="confirm-delete" class="px-5 py-2 rounded-md bg-rose-600 text-sm font-medium text-white hover:bg-rose-700 cursor-pointer transition">Hapus</button>
            </div>
        </div>
    </div>

@endsection