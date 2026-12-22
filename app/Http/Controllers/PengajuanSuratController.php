<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PengajuanSuratExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;
use App\Models\JenisSurat;
use Illuminate\Support\Arr;

class PengajuanSuratController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($request->ajax()) {
            $query = PengajuanSurat::with(['student', 'jenisSurat']);

            if ($user->role === 'mahasiswa') {
                $query->where('student_id', $user->student->id);
            }

            $search = $request->query('search');
            $status = $request->query('status');
            $sortable = ['created_at', 'status'];
            $sort = $request->query('sort');
            $direction = $request->query('direction');

            $query->when($search, function ($q) use ($search) {
                $q->whereHas('student', function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                       ->orWhere('npm', 'like', "%{$search}%");
                });
            });

            $query->when($status, fn ($q) => $q->where('status', $status));

            if (in_array($sort, $sortable) && in_array($direction, ['asc', 'desc'])) {
                $query->orderBy($sort, $direction);
            } else {
                $query->latest();
            }

            $pengajuan = $query->paginate(10);

            return response()->json([
                'data' => $pengajuan->items(),
                'current_page' => $pengajuan->currentPage(),
                'last_page' => $pengajuan->lastPage(),
                'per_page' => $pengajuan->perPage(),
                'total' => $pengajuan->total(),
                'sort' => $sort,
                'direction' => $direction,
                'search' => $search,
                'status' => $status,
                'role' => $user->role,
            ]);
        }

        return view('pengajuan-surat.index', [
            'jenisSuratList' => $user->role === 'mahasiswa'
                ? \App\Models\JenisSurat::orderBy('nama')->get()
                : collect(),
        ]);
    }

    public function create(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        $jenisSuratList = JenisSurat::orderBy('nama')->get(['id', 'nama']);

        return view('pengajuan-surat.create', compact('student', 'jenisSuratList'));
    }

    public function store(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        $data = $request->validate([
            'jenis_surat_id' => ['required', 'integer', Rule::exists('jenis_surat', 'id')->withoutTrashed()],
            'keperluan' => 'required|string|max:250',
        ]);

        $student->pengajuanSurat()->create([
            ...$data,
            'status' => 'diajukan',
        ]);

        $request->session()->flash('success', 'Pengajuan surat berhasil dikirim.');

        if ($request->ajax()) {
            return response()->json(['redirect' => route('pengajuan-surat.riwayat')], 201);
        }

        return redirect()->route('pengajuan-surat.riwayat');
    }

    public function riwayat(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:diajukan,disetujui,ditolak',
            'urut' => 'nullable|in:asc,desc',
            'page' => 'nullable|integer|min:1',
        ]);

        $query = $student->pengajuanSurat()->with('jenisSurat:id,nama');

        if ($request->filled('search')) {
            $query->whereHas('jenisSurat', fn ($q) =>
                $q->where('nama', 'like', '%' . $request->search . '%')
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $riwayat = $query->orderBy('created_at', $request->urut ?: 'desc')
            ->orderByDesc('id')->paginate(10);

        $meta = Arr::only($riwayat->toArray(), [
            'current_page', 'last_page', 'per_page', 'total', 'from', 'to',
        ]);

        return view('pengajuan-surat.riwayat', compact('riwayat', 'meta'))
            ->fragmentIf($request->ajax(), 'tabel');
    }

    public function updateStatus(Request $request, PengajuanSurat $pengajuan)
    {
        if ($pengajuan->status !== 'diajukan') {
            return response()->json([
                'message' => 'Pengajuan ini sudah diproses sebelumnya dan tidak bisa diubah lagi.',
            ], 422);
        }

        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:250',
        ]);

        if ($data['status'] === 'disetujui') {
            $data['nomor_surat'] = $this->generateNomorSurat($pengajuan);
        }

        $data['tanggal_diproses'] = now();

        $pengajuan->update($data);

        return response()->json([
            'message' => 'Status pengajuan berhasil diperbarui!',
            'data' => $pengajuan->fresh(['student', 'jenisSurat']),
        ]);
    }

    private function generateNomorSurat(PengajuanSurat $pengajuan): string
    {
        $urut = PengajuanSurat::whereNotNull('nomor_surat')->count() + 1;
        return sprintf('%03d/SURAT/%s', $urut, now()->format('Y'));
    }

    public function downloadSurat(PengajuanSurat $pengajuan)
    {
        $user = Auth::user();

        if ($user->role === 'mahasiswa') {
            if (!$user->student || $pengajuan->student_id !== $user->student->id) {
                abort(403);
            }
        }

        if ($pengajuan->status !== 'disetujui') {
            abort(404, 'Surat belum disetujui.');
        }

        $pdf = Pdf::loadView('surat.template', [
            'pengajuan' => $pengajuan->load(['student', 'jenisSurat']),
        ]);

        $filename = 'surat-' . str_replace(' ', '-', strtolower($pengajuan->jenisSurat->kode)) . '-' . $pengajuan->student->npm . '.pdf';

        return $pdf->download($filename);
    }

    public function exportXlsx(Request $request)
    {
        $export = new PengajuanSuratExport(
            search: $request->query('search'),
            status: $request->query('status'),
        );

        return Excel::download($export, 'laporan-pengajuan-surat-' . now()->format('Y-m-d') . '.xlsx');
    }
}