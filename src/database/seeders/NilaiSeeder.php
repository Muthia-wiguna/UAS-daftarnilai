<?php

namespace Database\Seeders;

use App\Models\Nilai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Nilai::create([
            'mahasiswa_id' => 1,
            'mata_kuliah_id' => 1,
            'nilai' => 85,
            'grade' => 'A',
        ]);
    }
}
