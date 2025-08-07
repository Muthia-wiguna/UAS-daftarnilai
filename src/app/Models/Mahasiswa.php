<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama', 'nim', 'angkatan', 'program_studi'
    ];

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function antrianKoleksiNilai()
    {
        return $this->hasMany(AntrianKoreksiNilai::class);
    }

    public function rujukanAkademik()
    {
        return $this->hasMany(RujukanAkademik::class);
    }
}