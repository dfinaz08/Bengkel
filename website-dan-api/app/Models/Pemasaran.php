<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemasaran extends Model
{
    use SoftDeletes;

    protected $table = 'pemasaran';

    protected $fillable = [
        'nama',
        'foto',
        'nomor_telepon',
    ];

    public function daftarUnit()
    {
        return $this->hasMany(Unit::class);
    }
}
