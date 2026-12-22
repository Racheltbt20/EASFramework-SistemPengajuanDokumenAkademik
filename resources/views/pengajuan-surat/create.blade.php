@extends('layouts.app')

@section('title', 'Ajukan Surat')

@section('content')
    <h1 class="text-2xl font-bold tracking-tight mb-10">Ajukan Surat</h1>

    <div class="grid md:grid-cols-5 gap-10 md:gap-16">
        {{-- Identitas mahasiswa --}}
        <section class="md:col-span-2">
            <h2 class="font-semibold text-lg mb-5">Identitas Mahasiswa</h2>
            <dl class="divide-y divide-slate-100 border-y border-slate-200">
                @foreach (['Nama' => $student->nama, 'NPM' => $student->npm, 'Jurusan' => $student->jurusan, 'Angkatan' => $student->angkatan] as $label => $nilai)
                    <div class="py-4">
                        <dt class="text-sm text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 font-medium">{{ $nilai }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- Form pengajuan --}}
        <section class="md:col-span-3">
            <h2 class="font-semibold text-lg mb-5">Informasi Pengajuan</h2>
            <form id="ajukan-form" action="{{ route('pengajuan-surat.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="jenis_surat_id" class="block text-sm font-medium mb-2">Jenis Surat</label>
                    <select id="jenis_surat_id" name="jenis_surat_id" required class="select-surat w-full h-11 border border-slate-300 rounded-lg px-4 pr-10 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                        <option value="" disabled selected>Pilih jenis surat</option>
                        @foreach ($jenisSuratList as $jenis)
                            <option value="{{ $jenis->id }}" @selected(old('jenis_surat_id') == $jenis->id)>{{ $jenis->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="keperluan" class="block text-sm font-medium mb-2">Keperluan</label>
                    <textarea id="keperluan" name="keperluan" required maxlength="250" placeholder="Jelaskan keperluan pengajuan surat..." class="w-full h-36 resize-none overflow-y-auto border border-slate-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('keperluan') }}</textarea>
                    <p class="text-xs text-slate-400 text-right mt-1"><span id="jumlah-karakter">0</span>/250</p>
                </div>

                <p id="ajukan-error" role="alert" class="text-sm text-rose-600 empty:hidden">{{ $errors->first() }}</p>

                @if ($jenisSuratList->isEmpty())
                    <p class="text-sm text-amber-700">Belum ada jenis surat yang tersedia.</p>
                @endif

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-sm hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" @disabled($jenisSuratList->isEmpty()) class="px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm rounded-lg transition cursor-pointer disabled:opacity-50">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection