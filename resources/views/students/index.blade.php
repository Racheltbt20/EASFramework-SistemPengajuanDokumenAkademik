@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3 mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Data Mahasiswa</h1>
        <button type="button" id="btn-tambah" class="shrink-0 rounded-md bg-teal-700 hover:bg-teal-800 px-4 py-2.5 text-sm font-medium text-white cursor-pointer transition">+ Tambah Mahasiswa</button>
    </div>
    <div id="alert-container">
        @if (session('success'))
            <x-alert type="success" :dismissible="true">{{ session('success') }}</x-alert>
        @endif
    </div>

    <div id="student-list" data-url="{{ route('students.index') }}" data-store-url="{{ route('students.store') }}"
         data-update-url="{{ route('students.update', ':id') }}" data-delete-url="{{ route('students.destroy', ':id') }}">

        @include('partials.search-bar')

        {{-- Tabel mahasiswa --}}
        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-600">
                    <tr class="hidden md:table-row">
                        <th class="w-16 px-4 py-3.5 font-semibold">No</th>
                        <x-sort-header column="npm" label="NPM" />
                        <x-sort-header column="nama" label="Nama" />
                        <x-sort-header column="jurusan" label="Jurusan" />
                        <x-sort-header column="angkatan" label="Angkatan" />
                        <th class="px-4 py-3.5 text-center font-semibold">Aksi</th>
                    </tr>
                    <tr class="md:hidden">
                        <th class="px-4 py-3.5 font-semibold">Mahasiswa</th>
                        <th class="px-4 py-3.5 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody id="student-rows" class="divide-y divide-slate-100">
                    <tr><td colspan="6" class="py-8 text-center text-slate-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        @include('partials.pagination')
    </div>

    <div id="student-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90dvh] overflow-y-auto p-5 sm:p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 id="student-modal-title" class="text-lg font-bold text-slate-800">Tambah Mahasiswa</h2>
                <button type="button" id="student-modal-close" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
            </div>

            <form id="student-form">
                <input type="hidden" id="student-id" name="id">

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <x-form-field label="NPM" name="npm" :show-error="false" />
                        <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="npm"></p>
                    </div>

                    <div>
                        <x-form-field label="Angkatan" name="angkatan" :show-error="false" />
                        <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="angkatan"></p>
                    </div>
                </div>

                <div class="mb-4">
                    <x-form-field label="Nama" name="nama" :show-error="false" />
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="nama"></p>
                </div>

                <div class="mb-4">
                    <label for="modal-jurusan" class="block text-base font-medium mb-2 text-slate-700">Jurusan</label>
                    <select id="modal-jurusan" name="jurusan" required class="select-surat w-full">
                        <option value="" disabled selected hidden>Pilih Jurusan</option>
                        <option value="Informatika">Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Sains Data">Sains Data</option>
                        <option value="Bisnis Digital">Bisnis Digital</option>
                        <option value="Kedokteran">Kedokteran</option>
                        <option value="Akuntansi">Akuntansi</option>
                        <option value="Ilmu Komunikasi">Ilmu Komunikasi</option>
                    </select>
                    <p class="field-error hidden text-rose-600 text-sm mt-1" data-field="jurusan"></p>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <x-button type="button" id="student-modal-cancel" variant="secondary">Batal</x-button>
                    <x-button type="submit" variant="primary">Simpan</x-button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md rounded-xl bg-white shadow-xl p-6 sm:p-8">
            <h2 class="text-lg font-semibold text-slate-800">Hapus Mahasiswa dan Akunnya?</h2>

            <div class="mt-5">
                <p id="hapus-nama" class="font-medium text-slate-800"></p>
                <p id="hapus-npm" class="mt-1 text-sm text-slate-500"></p>
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <button type="button" id="confirm-cancel" class="px-5 py-2 rounded-md border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-100 cursor-pointer transition">Batal</button>
                <button type="button" id="confirm-delete" class="px-5 py-2 rounded-md bg-rose-600 text-sm font-medium text-white hover:bg-rose-700 cursor-pointer transition">Hapus</button>
            </div>
        </div>
    </div>

@endsection