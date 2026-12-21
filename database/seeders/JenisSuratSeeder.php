<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        JenisSurat::create([
            'nama' => 'Surat Keterangan Aktif Kuliah',
            'kode' => 'aktif-kuliah',
            'pernyataan' => 'adalah benar mahasiswa aktif pada Fakultas Ilmu Komputer, Universitas Contoh. Surat ini diajukan untuk keperluan:',
        ]);

        JenisSurat::create([
            'nama' => 'Surat Keterangan Cuti Akademik',
            'kode' => 'cuti-akademik',
            'pernyataan' => 'adalah benar mahasiswa terdaftar pada Fakultas Ilmu Komputer, Universitas Contoh, dan telah mengajukan cuti akademik dengan alasan sebagai berikut:',
        ]);
    }
}