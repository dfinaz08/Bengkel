<?php

namespace Database\Seeders;

use App\Models\Tipe;
use Illuminate\Database\Seeder;

class TipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tipe::insert([
            [
                'nama' => 'Tipe 30/60',
                'slug' => 'tipe-30-60',
                'foto' => 'tipe/tipe-30-60.jpg',
                'ringkasan' => 'Rumah subsidi tipe 30/60 dirancang untuk pasangan muda atau keluarga kecil. Memiliki dua kamar tidur, satu kamar mandi, serta ruang tamu dan dapur terbuka. Desain efisien untuk kebutuhan dasar hunian.',
                'harga' => 168_000_000,
                'luas_bangunan' => 30.00,
                'luas_tanah' => 60.00,
            ],
            [
                'nama' => 'Tipe 32/60',
                'slug' => 'tipe-32-60',
                'foto' => 'tipe/tipe-32-60.jpg',
                'ringkasan' => 'Tipe 32/60 merupakan pengembangan dari rumah subsidi standar dengan tambahan ruang yang lebih lega. Cocok untuk keluarga kecil yang menginginkan kenyamanan lebih dalam keterbatasan biaya.',
                'harga' => 172_000_000,
                'luas_bangunan' => 32.00,
                'luas_tanah' => 60.00,
            ],
            [
                'nama' => 'Tipe 34/60',
                'slug' => 'tipe-34-60',
                'foto' => 'tipe/tipe-34-60.jpg',
                'ringkasan' => 'Dengan luas bangunan 34 m², tipe ini menawarkan tata ruang lebih fleksibel. Masih dalam kategori rumah subsidi dengan fasilitas dasar lengkap: 2 kamar tidur, ruang keluarga, dan kamar mandi.',
                'harga' => 174_000_000,
                'luas_bangunan' => 34.00,
                'luas_tanah' => 60.00,
            ],
        ]);
    }
}
