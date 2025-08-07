<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Andi Setiawan',
            'nim' => '202201001',
            'angkatan' => 2022,
            'program_studi' => 'Teknik Informatika',
        ]);
    }
}
