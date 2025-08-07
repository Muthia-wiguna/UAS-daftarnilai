<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'nidn', 'keahlian'
    ];

    public function jadwalPerkuliahan()
    {
        return $this->hasMany(JadwalPerkuliahan::class);
    }

    public function rujukanAkademik()
    {
        return $this->hasMany(RujukanAkademik::class);
    }
}