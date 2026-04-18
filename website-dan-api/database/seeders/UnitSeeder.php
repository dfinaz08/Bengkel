<?php

namespace Database\Seeders;

use App\Enums\StatusUnit;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $totalBlok = 13;

        for ($i = 1; $i <= 20; $i++) {
            $blokIndex = rand(1, $totalBlok); // 1–13
            $blokHuruf = chr(64 + $blokIndex); // ASCII A = 65
            $nama = "Unit $blokHuruf-$i";

            $status = StatusUnit::cases();
            $statusTerpilih = $status[array_rand($status)];

            Unit::create([
                'nama' => $nama,
                'slug' => Str::slug($nama),
                'foto' => "unit/unit.jpg",
                'status' => $statusTerpilih,
                'tipe_id' => rand(1, 3),
                'blok_id' => $blokIndex,
                'pemasaran_id' => 1,
            ]);
        }
    }
}
