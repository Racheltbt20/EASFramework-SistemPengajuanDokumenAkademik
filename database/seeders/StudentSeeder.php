<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            Student::factory()->count(1000)->make()->each(function (Student $student) {
                $user = User::create([
                    'name' => $student->nama,
                    'email' => $student->npm . '@mahasiswa.test',
                    'password' => $student->npm,
                    'role' => 'mahasiswa',
                ]);

                Student::create([
                    'npm' => $student->npm,
                    'nama' => $student->nama,
                    'jurusan' => $student->jurusan,
                    'angkatan' => $student->angkatan,
                    'user_id' => $user->id,
                ]);
            });
        });
    }
}
