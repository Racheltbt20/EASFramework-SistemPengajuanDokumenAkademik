@extends('layouts.app')

@section('title', 'Riwayat Pengajuan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-8">
        <h1 class="text-2xl font-bold tracking-tight">Riwayat Pengajuan</h1>
        <a href="{{ route('pengajuan-surat.create') }}" class="px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold rounded-lg transition">Ajukan Surat</a>
    </div>

    @if (session('success'))
        <x-alert>{{ session('success') }}</x-alert>
    @endif

    {{-- Pencarian dan filter --}}
    <form id="filter-riwayat" action="{{ route('pengajuan-surat.riwayat') }}" class="flex flex-wrap items-center gap-3 mb-5">
        <input type="search" name="search" maxlength="100" value="{{ request('search') }}" placeholder="Cari jenis surat..." class="w-full sm:w-72 h-10 px-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
        <select name="status" aria-label="Filter status" class="select-surat sm:ml-auto h-10 px-4 pr-10 border border-slate-300 rounded-lg bg-white text-sm">
            <option value="">Semua Status</option>
            @foreach (['diajukan', 'disetujui', 'ditolak'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <select name="urut" aria-label="Urutan tanggal" class="select-surat h-10 px-4 pr-10 border border-slate-300 rounded-lg bg-white text-sm">
            <option value="desc">Terbaru</option>
            <option value="asc" @selected(request('urut') === 'asc')>Terlama</option>
        </select>
    </form>

    <p id="error-riwayat" role="alert" class="mb-3 text-sm text-rose-600 empty:hidden"></p>

    <div id="tabel-riwayat">
        @fragment('tabel')
            <div data-meta='@json($meta)' class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <tr>
                            <th class="px-4 py-4 font-medium">Jenis Surat</th>
                            <th class="px-4 py-4 font-medium hidden sm:table-cell">Tanggal</th>
                            <th class="px-3 py-4 font-medium">Status</th>
                            <th class="px-3 py-4 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($riwayat as $p)
                            @php
                                $tanggal = $p->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y');
                                $warna = match ($p->status) {
                                    'disetujui' => 'text-teal-700',
                                    'ditolak' => 'text-rose-600',
                                    default => 'text-amber-700',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-5 font-medium">
                                    {{ $p->jenisSurat?->nama ?? 'Jenis surat tidak tersedia' }}
                                    <p class="sm:hidden text-xs text-slate-500 mt-1">{{ $tanggal }}</p>
                                </td>
                                <td class="px-4 py-5 hidden sm:table-cell">{{ $tanggal }}</td>
                                <td class="px-3 py-5 font-semibold {{ $warna }}">{{ ucfirst($p->status) }}</td>
                                <td class="px-3 py-5 text-center">
                                    <button type="button" onclick="this.nextElementSibling.showModal()" class="px-4 py-2 rounded-md bg-slate-700 hover:bg-slate-800 text-white font-semibold cursor-pointer transition">Detail</button>

                                    {{-- Modal detail --}}
                                    <dialog class="m-auto w-[92%] max-w-lg max-h-[85dvh] overflow-y-auto p-7 rounded-xl text-left text-slate-800 backdrop:bg-slate-900/45">
                                        <h2 class="text-lg font-bold mb-6">Detail Pengajuan</h2>
                                        <dl class="space-y-5">
                                            <div>
                                                <dt class="text-slate-500 mb-1">Jenis Surat</dt>
                                                <dd class="font-semibold">{{ $p->jenisSurat?->nama ?? '-' }}</dd>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <dt class="text-slate-500 mb-1">Tanggal Pengajuan</dt>
                                                    <dd>{{ $tanggal }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-slate-500 mb-1">Status</dt>
                                                    <dd class="font-semibold {{ $warna }}">{{ ucfirst($p->status) }}</dd>
                                                </div>
                                            </div>
                                            <div>
                                                <dt class="text-slate-500 mb-1">Keperluan</dt>
                                                <dd class="whitespace-pre-wrap wrap-anywhere">{{ $p->keperluan }}</dd>
                                            </div>
                                            @if ($p->nomor_surat)
                                                <div>
                                                    <dt class="text-slate-500 mb-1">Nomor Surat</dt>
                                                    <dd>{{ $p->nomor_surat }}</dd>
                                                </div>
                                            @endif
                                            @if ($p->catatan_admin)
                                                <div>
                                                    <dt class="text-slate-500 mb-1">Catatan Admin</dt>
                                                    <dd class="whitespace-pre-wrap wrap-anywhere">{{ $p->catatan_admin }}</dd>
                                                </div>
                                            @endif
                                        </dl>
                                        <form method="dialog" class="flex justify-end gap-3 mt-8">
                                            <button class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-lg cursor-pointer">Tutup</button>
                                            @if ($p->status === 'disetujui')
                                                <a href="{{ route('pengajuan-surat.download', $p) }}" class="px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white rounded-lg font-semibold">Unduh PDF</a>
                                            @endif
                                        </form>
                                    </dialog>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-14 text-slate-500">Tidak ada pengajuan yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endfragment
    </div>

    <div class="mt-5">
        @include('partials.pagination')
    </div>
@endsection