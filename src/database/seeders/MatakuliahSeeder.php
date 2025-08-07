<?php

namespace Database\Seeders;

use App\Models\Matakuliah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Matakuliah::create([
            'kode_mk' => 'IF101',
            'nama' => 'Algoritma dan Struktur Data',
            'sks' => 3,
            'semester' => 2,
        ]);
    }
}
