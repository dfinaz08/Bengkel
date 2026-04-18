<?php

namespace Database\Seeders;

use App\Enums\MetodePelunasan;
use App\Enums\StatusBooking;
use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Booking::insert([
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::MENUNGGU_PEMBAYARAN,
                'unit_id' => 1,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::TERBAYAR,
                'unit_id' => 2,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::PROSES_KREDIT,
                'unit_id' => 3,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::AKAD,
                'unit_id' => 4,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::GAGAL_AKAD,
                'unit_id' => 5,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::SELESAI,
                'unit_id' => 6,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::KADALUWARSA,
                'unit_id' => 7,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::KREDIT,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::DIBATALKAN,
                'unit_id' => 8,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::TUNAI,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::MENUNGGU_PEMBAYARAN,
                'unit_id' => 9,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::TUNAI,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::TERBAYAR,
                'unit_id' => 10,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::TUNAI,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::SELESAI,
                'unit_id' => 11,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::TUNAI,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::DIBATALKAN,
                'unit_id' => 12,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'biaya' => 500_000,
                'metode_pelunasan' => MetodePelunasan::TUNAI,
                'batas_pembayaran' => now()->addDay(),
                'status' => StatusBooking::KADALUWARSA,
                'unit_id' => 13,
                'pelanggan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
