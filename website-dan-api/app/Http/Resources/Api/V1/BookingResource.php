<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'biaya' => (int) $this->biaya,
            'metodePelunasan' => $this->metode_pelunasan,
            'batasPembayaran' => $this->batas_pembayaran,
            'status' => $this->status,
            'createdAt' => $this->created_at,
            'unit' => [
                'id' => (int) $this->unit?->id,
                'nama' => $this->unit?->nama,
                'foto' => asset(Storage::url($this->unit?->foto)),
                'tipe' => [
                    'nama' => $this->unit?->tipe?->nama,
                    'harga' => (int) $this->unit?->tipe?->harga,
                    'luasBangunan' => (float) $this->unit?->tipe?->luas_bangunan,
                    'luasTanah' => (float) $this->unit?->tipe?->luas_tanah,
                ],
                'blok' => [
                    'nama' => $this->unit?->blok?->nama,
                ],
                'pemasaran' => [
                    'nama' => $this->unit?->pemasaran?->nama,
                    'foto' => asset(Storage::url($this->unit?->pemasaran?->foto)),
                    'nomorTelepon' => $this->unit?->pemasaran?->nomor_telepon,
                ],
            ],
            'pembayaranBerhasil' => [
                'id' => (int) $this->pembayaranBerhasil?->id,
            ],
            \Log::info($this->pembayaranBerhasil?->id),
        ];
    }
}
