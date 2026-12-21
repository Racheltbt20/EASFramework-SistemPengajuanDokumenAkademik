<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['students', 'jenis_surat'] as $nama) {
            Schema::table($nama, function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        $this->aturanHapus('restrict');
    }

    public function down(): void
    {
        $this->aturanHapus('cascade');

        foreach (['students', 'jenis_surat'] as $nama) {
            Schema::table($nama, function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }

    private function aturanHapus(string $aksi): void
    {
        Schema::table('pengajuan_surat', function (Blueprint $table) use ($aksi) {
            foreach (['student_id' => 'students', 'jenis_surat_id' => 'jenis_surat'] as $kolom => $tabel) {
                $table->dropForeign([$kolom]);
                $table->foreign($kolom)->references('id')->on($tabel)->onDelete($aksi);
            }
        });
    }
};