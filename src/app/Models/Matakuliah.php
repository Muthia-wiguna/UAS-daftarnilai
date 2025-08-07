<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_mk', 'nama', 'sks', 'semester'
    ];

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function jadwalPerkuliahan()
    {
        return $this->hasMany(JadwalPerkuliahan::class);
    }

    public function antrianKoleksiNilai()
    {
        return $this->hasMany(AntrianKoreksiNilai::class);
    }
}
