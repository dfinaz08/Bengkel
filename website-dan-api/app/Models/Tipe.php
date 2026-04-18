<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tipe extends Model
{
    use SoftDeletes;

    protected $table = 'tipe';

    protected $fillable = [
        'nama',
        'slug',
        'foto',
        'ringkasan',
        'harga',
        'luas_bangunan',
        'luas_tanah',
    ];

    protected function casts()
    {
        return [
            'luas_bangunan' => 'float',
            'luas_tanah' => 'float',
        ];
    }

    public function daftarFasilitas()
    {
        return $this->hasMany(Fasilitas::class);
    }

    public function daftarUnit()
    {
        return $this->hasMany(Unit::class);
    }

    public function daftarGaleri()
    {
        return $this->hasMany(GaleriTipe::class);
    }
}
