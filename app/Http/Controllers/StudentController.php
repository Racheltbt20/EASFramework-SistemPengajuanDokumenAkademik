<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Student::query();

            $search = $request->query('search');
            $sortable = ['npm', 'nama', 'jurusan', 'angkatan'];
            $sort = $request->query('sort');
            $direction = $request->query('direction');

            $query->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('npm', 'like', "%{$search}%");
            });

            if (in_array($sort, $sortable) && in_array($direction, ['asc', 'desc'])) {
                $query->orderBy($sort, $direction);
            } else {
                $query->latest();
            }

            $students = $query->paginate(10);

            return response()->json([
                'data' => $students->items(),
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
                'per_page' => $students->perPage(),
                'total' => $students->total(),
                'links' => $students->linkCollection(),
                'sort' => $sort,
                'direction' => $direction,
                'search' => $search,
            ]);
        }

        return view('students.index');
    }

    public function create()
    {
        
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'npm' => 'required|numeric|digits:11|unique:students,npm',
            'nama' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:100',
            'jurusan' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:50',
            'angkatan' => 'required|digits:4',
        ]);

        $student = Student::create($data);

        return response()->json([
            'message' => 'Data Mahasiswa berhasil ditambahkan!',
            'data' => $student,
        ], 201);
    }

    public function show(string $id)
    {
 
    }

    public function edit(Student $student)
    {
        
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'npm' => 'required|numeric|digits:11|unique:students,npm,' . $student->id,
            'nama' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:100',
            'jurusan' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:50',
            'angkatan' => 'required|digits:4',
        ]);

        $student->update($data);

        return response()->json([
            'message' => 'Data Mahasiswa berhasil diperbarui!',
            'data' => $student,
        ]);
    }

    public function destroy(Request $request, Student $student)
    {
        $student->delete();

        return response()->json(['message' => 'Data Mahasiswa berhasil dihapus!']);
    }
}