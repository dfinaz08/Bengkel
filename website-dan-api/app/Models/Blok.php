<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blok extends Model
{
    use SoftDeletes;

    protected $table = 'blok';

    protected $fillable = [
        'nama',
    ];

    public function daftarUnit()
    {
        return $this->hasMany(Unit::class);
    }
}
