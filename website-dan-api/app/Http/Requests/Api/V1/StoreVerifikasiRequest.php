<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreVerifikasiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nomor_ktp' => ['required'],
            'tempat_tanggal_lahir' => ['required'],
            'agama' => ['required'],
            'alamat' => ['required'],
            'kode_pos' => ['required'],
            'nomor_telepon' => ['required'],
            'jumlah_tanggungan' => ['required', 'numeric'],
            'nama_perusahaan' => ['required'],
            'alamat_perusahaan' => ['required'],
            'nomor_telepon_perusahaan' => ['required'],
            'nama_atasan' => ['required'],
            'nomor_telepon_atasan' => ['required'],
            'jabatan' => ['required'],
            'gaji_perbulan' => ['required'],
            'total_pendapatan_perbulan' => ['required'],
        ];
    }
}
