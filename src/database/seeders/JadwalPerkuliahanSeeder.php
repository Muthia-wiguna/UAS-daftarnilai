<?php

namespace Database\Seeders;

use App\Models\JadwalPerkuliahan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalPerkuliahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JadwalPerkuliahan::create([
            'mata_kuliah_id' => 1,
            'dosen_id' => 1,
            'hari' => 'Senin',
            'jam' => '08:00 - 10:00',
            'ruang' => 'R101',
        ]);
    }
}
