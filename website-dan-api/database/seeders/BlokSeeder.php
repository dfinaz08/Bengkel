<?php

namespace Database\Seeders;

use App\Models\Blok;
use Illuminate\Database\Seeder;

class BlokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blok::insert([
            ['nama' => 'Blok A'],
            ['nama' => 'Blok B'],
            ['nama' => 'Blok C'],
            ['nama' => 'Blok D'],
            ['nama' => 'Blok E'],
            ['nama' => 'Blok F'],
            ['nama' => 'Blok G'],
            ['nama' => 'Blok H'],
            ['nama' => 'Blok I'],
            ['nama' => 'Blok J'],
            ['nama' => 'Blok K'],
            ['nama' => 'Blok L'],
            ['nama' => 'Blok M'],
            ['nama' => 'Blok N'],
        ]);
    }
}
