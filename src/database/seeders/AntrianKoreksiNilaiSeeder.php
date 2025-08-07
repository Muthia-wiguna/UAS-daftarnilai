<?php

namespace Database\Seeders;

use App\Models\AntrianKoreksiNilai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AntrianKoreksiNilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AntrianKoreksiNilai::create([
            'mahasiswa_id' => 1,
            'mata_kuliah_id' => 1,
            'status' => 'menunggu',
        ]);
    }
}
