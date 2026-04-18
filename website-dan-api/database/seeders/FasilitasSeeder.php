<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Fasilitas::insert([
            [
                'nama' => 'Tembok',
                'foto' => 'tembok.jpg',
                'deskripsi' => 'Dinding bata merah diplester dan diaci, memberikan kekuatan struktural dasar dengan biaya efisien.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Cat',
                'foto' => 'cat.jpg',
                'deskripsi' => 'Cat tembok standar berbasis air (water-based), warna netral, digunakan untuk bagian dalam dan luar.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Rangka',
                'foto' => 'rangka.jpg',
                'deskripsi' => 'Menggunakan rangka atap baja ringan standar, ekonomis dan cukup kuat untuk menopang genteng beton ringan.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Lantai',
                'foto' => 'lantai.jpg',
                'deskripsi' => 'Lantai keramik ukuran 30x30 cm warna polos, sesuai standar rumah subsidi.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Plafon',
                'foto' => 'plafon.jpg',
                'deskripsi' => 'Plafon triplek atau gypsum rangka kayu/besi hollow, finishing cat putih sederhana.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Atap',
                'foto' => 'atap.jpg',
                'deskripsi' => 'Atap genteng beton ringan atau gelombang asbes semen dengan kemiringan standar 30 derajat.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Sanitasi',
                'foto' => 'sanitasi.jpg',
                'deskripsi' => 'Toilet jongkok, lantai kamar mandi keramik polos, dinding setengah tinggi diplester dan dicat.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Pintu',
                'foto' => 'pintu.jpg',
                'deskripsi' => 'Pintu utama dari kayu panel, pintu kamar dan kamar mandi dari bahan PVC atau triplek.',
                'tipe_id' => 1,
            ],
            [
                'nama' => 'Instalasi Listrik',
                'foto' => 'listrik.jpg',
                'deskripsi' => 'Listrik 900–1300 watt (tergantung daerah), kabel standar SNI, dilengkapi saklar dan stop kontak di ruang utama.',
                'tipe_id' => 1,
            ],
        ]);

        $subsidiFasilitas = Fasilitas::where('tipe_id', 1)->get();

        foreach ([2, 3] as $tipeId) {
            foreach ($subsidiFasilitas as $item) {
                Fasilitas::create([
                    'nama' => $item->nama,
                    'foto' => $item->foto,
                    'deskripsi' => $item->deskripsi,
                    'tipe_id' => $tipeId,
                ]);
            }
        }
    }
}
