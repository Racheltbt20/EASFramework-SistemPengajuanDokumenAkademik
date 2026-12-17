<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\Student;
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
        $totalMahasiswa = Student::count();

        $perJurusan = Student::selectRaw('jurusan, COUNT(*) as total')
            ->groupBy('jurusan')
            ->orderBy('jurusan')
            ->get();

        $perAngkatan = Student::selectRaw('angkatan, COUNT(*) as total')
            ->groupBy('angkatan')
            ->orderBy('angkatan')
            ->get();

        $totalPengajuan = PengajuanSurat::count();
        $pengajuanPending = PengajuanSurat::whereIn('status', ['diajukan', 'diproses'])->count();
        $perStatus = PengajuanSurat::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        return view('dashboard', compact(
            'totalMahasiswa', 'perJurusan', 'perAngkatan',
            'totalPengajuan', 'pengajuanPending', 'perStatus'
        ));
    }

    private function mahasiswaDashboard($user)
    {
        $student = $user->student;

        $pengajuanTerbaru = $student
            ? $student->pengajuanSurat()->with('jenisSurat')->latest()->take(5)->get()
            : collect();

        $totalPengajuan = $student ? $student->pengajuanSurat()->count() : 0;
        $pengajuanPending = $student
            ? $student->pengajuanSurat()->whereIn('status', ['diajukan', 'diproses'])->count()
            : 0;
        $pengajuanDisetujui = $student
            ? $student->pengajuanSurat()->where('status', 'disetujui')->count()
            : 0;

        return view('dashboard', compact(
            'student', 'pengajuanTerbaru', 'totalPengajuan', 'pengajuanPending', 'pengajuanDisetujui'
        ));
    }
}