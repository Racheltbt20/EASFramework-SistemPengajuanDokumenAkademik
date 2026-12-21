<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = JenisSurat::query();

            $search = $request->query('search');
            $sortable = ['nama', 'kode'];
            $sort = $request->query('sort');
            $direction = $request->query('direction');

            $query->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });

            if (in_array($sort, $sortable) && in_array($direction, ['asc', 'desc'])) {
                $query->orderBy($sort, $direction);
            } else {
                $query->latest();
            }

            $jenisSurat = $query->paginate(10);

            return response()->json([
                'data' => $jenisSurat->items(),
                'current_page' => $jenisSurat->currentPage(),
                'last_page' => $jenisSurat->lastPage(),
                'per_page' => $jenisSurat->perPage(),
                'total' => $jenisSurat->total(),
                'sort' => $sort,
                'direction' => $direction,
                'search' => $search,
            ]);
        }

        return view('jenis-surat.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:50|alpha_dash|unique:jenis_surat,kode',
            'pernyataan' => 'required|string|max:250',
        ]);

        $jenisSurat = JenisSurat::create($data);

        return response()->json([
            'message' => 'Jenis surat berhasil ditambahkan!',
            'data' => $jenisSurat,
        ], 201);
    }

    public function update(Request $request, JenisSurat $jenisSurat)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:50|alpha_dash|unique:jenis_surat,kode,' . $jenisSurat->id,
            'pernyataan' => 'required|string|max:250',
        ]);

        $jenisSurat->update($data);

        return response()->json([
            'message' => 'Jenis surat berhasil diperbarui!',
            'data' => $jenisSurat,
        ]);
    }

    public function destroy(JenisSurat $jenisSurat)
    {
        $jenisSurat->delete();

        return response()->json(['message' => 'Jenis surat berhasil dihapus!']);
    }
}