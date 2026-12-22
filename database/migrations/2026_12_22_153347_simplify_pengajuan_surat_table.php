<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengajuan_surat')
            ->where('status', 'diproses')
            ->update(['status' => 'diajukan']);

        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])
                ->default('diajukan')->change();

            $table->dropColumn('file_path');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'diproses', 'disetujui', 'ditolak'])
                ->default('diajukan')->change();

            $table->string('file_path')->nullable()->after('nomor_surat');
        });
    }
};