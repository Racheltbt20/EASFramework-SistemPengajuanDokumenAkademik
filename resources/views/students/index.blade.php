@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Data Mahasiswa</h1>
        <x-button type="button" id="btn-tambah" variant="primary">
            + Tambah Mahasiswa
        </x-button>
    </div>

    <div id="alert-container">
        @if (session('success'))
            <x-alert type="success" :dismissible="true">
                {{ session('success') }}
            </x-alert>
        @endif
    </div>

    <div
        id="student-list"
        data-url="{{ route('students.index') }}"
        data-store-url="{{ route('students.store') }}"
        data-update-url="{{ route('students.update', ':id') }}"
        data-delete-url="{{ route('students.destroy', ':id') }}"
    >
        @include('partials.search-bar')

        <table class="w-full bg-white rounded-2xl shadow overflow-hidden">
            <thead class="bg-slate-800 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">No</th>
                    <x-sort-header column="npm" label="NPM" />
                    <x-sort-header column="nama" label="Nama" />
                    <x-sort-header column="jurusan" label="Jurusan" />
                    <x-sort-header column="angkatan" label="Angkatan" />
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="student-rows">
                <tr>
                    <td colspan="6" class="px-4 py-4 text-center text-slate-500">Memuat data...</td>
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

    <div id="student-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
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
                    <select id="modal-jurusan" name="jurusan" class="w-full appearance-none border border-slate-300 rounded-xl pl-4 pr-10 py-3 text-base bg-no-repeat focus:outline-none focus:ring-2 focus:ring-teal-500" style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2364748b%22 stroke-width=%222%22><path stroke-linecap=%22round%22 stroke-linejoin=%22round%22 d=%22M19 9l-7 7-7-7%22/></svg>'); background-position: right 1rem center; background-size: 1.1rem;">
                        <option value="" disabled selected>Pilih Jurusan</option>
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

    <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
            <h2 class="text-lg font-bold text-slate-800 mb-2">Hapus Data?</h2>
            <p class="text-slate-500 mb-6">Yakin ingin menghapus data mahasiswa ini? Tindakan ini tidak bisa dibatalkan.</p>
            <div class="flex justify-center gap-2">
                <x-button type="button" id="confirm-cancel" variant="secondary">Batal</x-button>
                <x-button type="button" id="confirm-delete" variant="danger">Hapus</x-button>
            </div>
        </div>
    </div>

@endsection