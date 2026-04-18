<?php

namespace Database\Seeders;

use App\Enums\PeranUser;
use App\Models\Pelanggan;
use App\Models\Pemasaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('admin123'),
                'peran' => PeranUser::ADMIN,
            ],
            [
                'name' => 'Pelanggan',
                'email' => 'pelanggan@gmail.com',
                'password' => bcrypt('pelanggan123'),
                'peran' => PeranUser::PELANGGAN,
            ],
        ]);

        Pemasaran::insert([
            [
                'nama' => 'Pemasaran 1',
                'foto' => 'pemasaran/pemasaran-1.jpg',
                'nomor_telepon' => '6283100267158',
            ],
            [
                'nama' => 'Pemasaran 2',
                'foto' => 'pemasaran/pemasaran-2.jpg',
                'nomor_telepon' => '6283132637214',
            ],
            [
                'nama' => 'Pemasaran 3',
                'foto' => 'pemasaran/pemasaran-3.jpg',
                'nomor_telepon' => '623198005437',
            ],
        ]);

        Pelanggan::create([
            'nomor_ktp' => '1234567890123456',
            'tempat_tanggal_lahir' => 'Subang, 7 Juli 2005',
            'agama' => 'Islam',
            'alamat' => 'Subang',
            'kode_pos' => '4175',
            'nomor_telepon' => '083100267158',
            'jumlah_tanggungan' => 0,
            'nama_perusahaan' => 'Add Technologies',
            'alamat_perusahaan' => 'Subang',
            'nomor_telepon_perusahaan' => '083100265123',
            'nama_atasan' => 'Dafina',
            'nomor_telepon_atasan' => '083109876543',
            'jabatan' => 'Web Developer',
            'gaji_perbulan' => 8000000,
            'total_pendapatan_perbulan' => 10000000,
            'foto' => 'pelanggan/pelanggan.jpg',
            'foto_ktp' => 'ktp/foto.jpg',
            'foto_kk' => 'kk/foto.jpg',
            'foto_slip_gaji' => 'slip_gaji/foto.jpg',
            'terverifikasi' => true,
            'user_id' => 2,
        ]);
    }
}
