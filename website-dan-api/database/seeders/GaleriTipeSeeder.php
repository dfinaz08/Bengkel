<?php

namespace Database\Seeders;

use App\Models\GaleriTipe;
use Illuminate\Database\Seeder;

class GaleriTipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GaleriTipe::insert([
            [
                'judul' => 'Tampak Depan',
                'foto' => 'galeri-tipe-1.jpg',
                'ringkasan' => 'Fasad depan rumah subsidi sederhana dengan desain simetris, cat warna netral, dan atap pelana standar.',
                'tipe_id' => 1,
            ],
            [
                'judul' => 'Tampak Dalam',
                'foto' => 'galeri-tipe-2.jpg',
                'ringkasan' => 'Interior rumah terdiri dari dua kamar tidur, satu ruang tamu, dan dapur di bagian belakang. Tata ruang efisien tanpa sekat berlebih.',
                'tipe_id' => 1,
            ],
            [
                'judul' => 'Tampak Belakang',
                'foto' => 'galeri-tipe-3.jpg',
                'ringkasan' => 'Bagian belakang rumah dilengkapi area jemur sederhana dan akses langsung ke dapur dan kamar mandi.',
                'tipe_id' => 1,
            ],
            [
                'judul' => 'Tampak Depan',
                'foto' => 'galeri-tipe-4.jpg',
                'ringkasan' => 'Bagian depan rumah menampilkan kanopi teras sederhana dan jendela kayu standar, memberikan pencahayaan alami.',
                'tipe_id' => 2,
            ],
            [
                'judul' => 'Tampak Dalam',
                'foto' => 'galeri-tipe-5.jpg',
                'ringkasan' => 'Ruang dalam rumah memiliki layout terbuka antara ruang tamu dan dapur, dengan finishing lantai keramik putih.',
                'tipe_id' => 2,
            ],
            [
                'judul' => 'Tampak Belakang',
                'foto' => 'galeri-tipe-6.jpg',
                'ringkasan' => 'Tampak belakang memperlihatkan kamar mandi, dapur, dan ruang sisa untuk area servis seperti tempat cuci.',
                'tipe_id' => 2,
            ],
            [
                'judul' => 'Tampak Depan',
                'foto' => 'galeri-tipe-7.jpg',
                'ringkasan' => 'Desain depan rumah menampilkan pintu utama dari kayu lapis dan jendela dengan teralis besi untuk keamanan.',
                'tipe_id' => 3,
            ],
            [
                'judul' => 'Tampak Dalam',
                'foto' => 'galeri-tipe-8.jpg',
                'ringkasan' => 'Interior didesain dengan dua kamar dan ruang utama multifungsi, cocok sebagai ruang tamu dan ruang makan sekaligus.',
                'tipe_id' => 3,
            ],
            [
                'judul' => 'Tampak Belakang',
                'foto' => 'galeri-tipe-9.jpg',
                'ringkasan' => 'Area belakang dilengkapi dapur terbuka dan tempat cuci yang cukup untuk kebutuhan dasar rumah tangga.',
                'tipe_id' => 3,
            ],
        ]);
    }
}
