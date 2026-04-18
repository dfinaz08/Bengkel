<?php

namespace App\Models;

use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembayaran extends Model
{
    use SoftDeletes;

    protected $table = 'pembayaran';

    protected $fillable = [
        'order_id',
        'jumlah',
        'status',
        'booking_id',
    ];

    protected function casts()
    {
        return [
            'status' => StatusPembayaran::class,
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
