<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'student_id',
        'jenis_surat_id',
        'keperluan',
        'status',
        'catatan_admin',
        'nomor_surat',
        'file_path',
        'tanggal_diproses',
    ];

    protected $casts = [
        'tanggal_diproses' => 'datetime',
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class)->withTrashed();
    }
}