<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'Fasilitas';

    protected $fillable = [
        'nama',
        'foto',
        'deskripsi',
        'tipe_id',
    ];

    public function tipe()
    {
        return $this->belongsTo(Tipe::class);
    }
}
