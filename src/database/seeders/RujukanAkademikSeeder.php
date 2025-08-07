<?php

namespace Database\Seeders;

use App\Models\RujukanAkademik;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RujukanAkademikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RujukanAkademik::create([
            'dosen_id' => 1,
            'mahasiswa_id' => 1,
            'topik' => 'Kesulitan pada Struktur Data',
            'status' => 'belum ditindaklanjuti',
        ]);
    }
}
