<?php

namespace Database\Seeders;

use App\Models\GaleriUnit;
use Illuminate\Database\Seeder;

class GaleriUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galeriData = [];
        $titles = ['Tampak Depan', 'Tampak Dalam', 'Tampak Belakang'];
        $fotos = ['tampak-depan.jpg', 'tampak-dalam.jpg', 'tampak-belakang.jpg'];
        $ringkasans = [
            'Bagian depan unit ini menampilkan desain fasad sederhana dengan cat warna netral dan teras kecil untuk bersantai.',
            'Ruang dalam terdiri dari ruang tamu dan dua kamar tidur dengan pencahayaan alami dari jendela samping.',
            'Bagian belakang rumah memiliki area dapur terbuka dan ruang jemur minimalis, cukup untuk kebutuhan harian.',
        ];

        for ($unitId = 1; $unitId <= 12; $unitId++) {
            for ($i = 0; $i < 3; $i++) {
                $galeriData[] = [
                    'judul' => $titles[$i],
                    'foto' => $fotos[$i],
                    'ringkasan' => $ringkasans[$i],
                    'unit_id' => $unitId,
                ];
            }
        }

        GaleriUnit::insert($galeriData);
    }
}
