<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        return $this->mahasiswaDashboard($user);
    }

    private function adminDashboard()
    {
        // Menghitung jumlah pengajuan berdasarkan status
        $perStatus = PengajuanSurat::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalPengajuan = $perStatus->sum();
        $pengajuanPending = $perStatus->get('diajukan', 0);
        $pengajuanDisetujui = $perStatus->get('disetujui', 0);
        $pengajuanDitolak = $perStatus->get('ditolak', 0);

        // Lima pengajuan terbaru yang belum diproses
        $pengajuanMenunggu = PengajuanSurat::with([
                'student:id,npm,nama',
                'jenisSurat:id,nama',
            ])
            ->where('status', 'diajukan')
            ->latest()
            ->orderByDesc('id')
            ->limit(5)
            ->get([
                'id',
                'student_id',
                'jenis_surat_id',
                'created_at',
            ]);

        return view('dashboard', compact(
            'totalPengajuan',
            'pengajuanPending',
            'pengajuanDisetujui',
            'pengajuanDitolak',
            'pengajuanMenunggu'
        ));
    }

    private function mahasiswaDashboard($user)
    {
        $student = $user->student;

        $pengajuanTerbaru = $student?->pengajuanSurat()
            ->with('jenisSurat:id,nama')
            ->latest()
            ->orderByDesc('id')
            ->limit(5)
            ->get() ?? collect();

        return view('beranda', compact('student', 'pengajuanTerbaru'));
    }
}