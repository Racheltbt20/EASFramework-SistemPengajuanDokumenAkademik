<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected static array $jurusanOptions = [
        'Informatika',
        'Sistem Informasi',
        'Sains Data',
        'Bisnis Digital',
        'Kedokteran',
        'Akuntansi',
        'Ilmu Komunikasi',
    ];

    public function definition(): array
    {
        $angkatan = $this->faker->numberBetween(2018, 2026);
        $yearSuffix = substr((string) $angkatan, 2, 2);

        $nama = preg_replace('/[^A-Za-z\s]/', '', $this->faker->name());
        $nama = trim(preg_replace('/\s+/', ' ', $nama));

        return [
            'npm' => $yearSuffix . $this->faker->unique()->numerify('#########'),
            'nama' => $nama,
            'jurusan' => $this->faker->randomElement(self::$jurusanOptions),
            'angkatan' => $angkatan,
        ];
    }
}