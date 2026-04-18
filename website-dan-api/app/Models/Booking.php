<?php

namespace App\Models;

use App\Enums\MetodePelunasan;
use App\Enums\StatusBooking;
use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $table = 'booking';

    protected $fillable = [
        'biaya',
        'metode_pelunasan',
        'batas_pembayaran',
        'status',
        'unit_id',
        'pelanggan_id',
    ];

    protected function casts()
    {
        return [
            'metode_pelunasan' => MetodePelunasan::class,
            'batas_pembayaran' => 'datetime',
            'status' => StatusBooking::class,
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function daftarPembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembayaranBerhasil()
    {
        return $this->hasOne(Pembayaran::class)
            ->where('status', StatusPembayaran::BERHASIL);
    }

    public function scopeOrderByRawStatus(Builder $query): Builder
    {
        $statuses = "";

        foreach (StatusBooking::cases() as $index => $status) {
            $statuses .= "WHEN '$status->value' THEN $index ";
        }

        $sql = "CASE status $statuses END";

        return $query->orderByRaw($sql);
    }
}
