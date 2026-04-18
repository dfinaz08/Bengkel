<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreVerifikasiRequest;
use App\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function store(StoreVerifikasiRequest $request)
    {
        $user = $request->user();

        $user->pelanggan()->create([
            'nomor_ktp' => $request->nomor_ktp,
            'tempat_tanggal_lahir' => $request->tempat_tanggal_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'kode_pos' => $request->kode_pos,
            'nomor_telepon' => $request->nomor_telepon,
            'jumlah_tanggungan' => $request->jumlah_tanggungan,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat_perusahaan' => $request->alamat_perusahaan,
            'nomor_telepon_perusahaan' => $request->nomor_telepon_perusahaan,
            'nama_atasan' => $request->nama_atasan,
            'nomor_telepon_atasan' => $request->nomor_telepon_atasan,
            'jabatan' => $request->jabatan,
            'gaji_perbulan' => $request->gaji_perbulan,
            'total_pendapatan_perbulan' => $request->total_pendapatan_perbulan,
            'terverifikasi' => false,
            'foto' => $request->file('foto')->store('foto-pelanggan', 'public'),
            'foto_ktp' => $request->file('foto')->store('foto-ktp', 'public'),
            'foto_kk' => $request->file('foto')->store('foto-kk', 'public'),
            'foto_slip_gaji' => $request->file('foto')->store('foto-slip_gaji', 'public'),
        ]);

        return response()->json(new UserResource($user->load('pelanggan')));
    }
}
