<?php

namespace App\Http\Controllers;

use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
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

        return view('dashboard', compact('totalMahasiswa', 'perJurusan', 'perAngkatan'));
    }
}