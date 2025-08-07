<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dosen::create([
            'nama' => 'Dr. Budi Santosa',
            'nidn' => '0123456789',
            'keahlian' => 'Pemrograman',
        ]);

        Dosen::create([
            'nama' => 'Prof. Lina Marlina, M.Sc.',
            'nidn' => '9876543210',
            'email' => 'lina@kampus.ac.id'
        ]);
    }
}
