<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use SoftDeletes;

    protected $table = 'pelanggan';

    protected $fillable = [
        'nomor_ktp',
        'tempat_tanggal_lahir',
        'agama',
        'alamat',
        'kode_pos',
        'nomor_telepon',
        'jumlah_tanggungan',
        'nama_perusahaan',
        'alamat_perusahaan',
        'nomor_telepon_perusahaan',
        'nama_atasan',
        'nomor_telepon_atasan',
        'jabatan',
        'gaji_perbulan',
        'total_pendapatan_perbulan',
        'terverifikasi',
        'user_id',
    ];

    protected function casts()
    {
        return [
            'terverifikasi' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function daftarBooking()
    {
        return $this->hasMany(Booking::class);
    }
}
