<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,
            TipeSeeder::class,
            GaleriTipeSeeder::class,
            FasilitasSeeder::class,
            BlokSeeder::class,
            UnitSeeder::class,
            GaleriUnitSeeder::class,
            // BookingSeeder::class,
        ]);
    }
}
