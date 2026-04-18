<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriUnit extends Model
{
    protected $table = 'galeri_unit';

    protected $fillable = [
        'judul',
        'foto',
        'ringkasan',
        'unit_id',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
