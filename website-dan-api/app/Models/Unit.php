<?php

namespace App\Models;

use App\Enums\StatusUnit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $table = 'unit';

    protected $fillable = [
        'nama',
        'slug',
        'foto',
        'status',
        'tipe_id',
        'blok_id',
        'pemasaran_id',
    ];

    protected function casts()
    {
        return [
            'status' => StatusUnit::class,
        ];
    }

    public function tipe()
    {
        return $this->belongsTo(Tipe::class);
    }

    public function blok()
    {
        return $this->belongsTo(Blok::class);
    }

    public function pemasaran()
    {
        return $this->belongsTo(Pemasaran::class);
    }

    public function daftarGaleri()
    {
        return $this->hasMany(GaleriUnit::class);
    }

    public function daftarBooking()
    {
        return $this->hasMany(Booking::class);
    }
}
