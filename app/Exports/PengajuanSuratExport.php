<?php

namespace App\Exports;

use App\Models\PengajuanSurat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PengajuanSuratExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        private ?string $search = null,
        private ?string $status = null,
    ) {}

    public function collection(): Collection
    {
        $query = PengajuanSurat::with(['student', 'jenisSurat']);

        $query->when($this->search, function ($q) {
            $q->whereHas('student', function ($q2) {
                $q2->where('nama', 'like', "%{$this->search}%")
                   ->orWhere('npm', 'like', "%{$this->search}%");
            });
        });

        $query->when($this->status, fn ($q) => $q->where('status', $this->status));

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return ['No', 'NPM', 'Nama Mahasiswa', 'Jurusan', 'Jenis Surat', 'Keperluan', 'Status', 'Nomor Surat', 'Tanggal Diajukan', 'Tanggal Diproses'];
    }

    public function map($pengajuan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $pengajuan->student->npm,
            $pengajuan->student->nama,
            $pengajuan->student->jurusan,
            $pengajuan->jenisSurat->nama,
            $pengajuan->keperluan,
            ucfirst($pengajuan->status),
            $pengajuan->nomor_surat ?? '-',
            $pengajuan->created_at->format('d-m-Y'),
            $pengajuan->tanggal_diproses?->format('d-m-Y') ?? '-',
        ];
    }
}