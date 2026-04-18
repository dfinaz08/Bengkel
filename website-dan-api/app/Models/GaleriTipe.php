<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriTipe extends Model
{
    protected $table = 'galeri_tipe';

    protected $fillable = [
        'judul',
        'foto',
        'ringkasan',
        'tipe_id',
    ];

    public function tipe()
    {
        return $this->belongsTo(Tipe::class);
    }
}
