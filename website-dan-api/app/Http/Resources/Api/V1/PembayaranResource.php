<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PembayaranResource extends JsonResource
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
            'orderId' => $this->order_id,
            'booking' => [
                'id' => (int) $this->booking->id,
                'biaya' => (int) $this->booking->biaya,
                'metodePelunasan' => $this->booking->metode_pelunasan,
                'tanggalBooking' => $this->booking->created_at,
                'unit' => [
                    'id' => (int) $this->booking->unit->id,
                    'nama' => $this->booking->unit->nama,
                    'foto' => asset(Storage::url($this->booking->unit->foto)),
                    'tipe' => [
                        'id' => (int) $this->booking->unit->tipe->id,
                        'nama' => $this->booking->unit->tipe->nama,
                        'harga' => (int) $this->booking->unit->tipe->harga,
                    ],
                    'blok' => [
                        'id' => (int) $this->booking->unit->blok->id,
                        'nama' => $this->booking->unit->blok->nama,
                    ],
                    'pemasaran' => [
                        'id' => (int) $this->booking->unit->pemasaran->id,
                        'nama' => $this->booking->unit->pemasaran->nama,
                        'foto' => asset(Storage::url($this->booking->unit->pemasaran->foto)),
                        'nomorTelepon' => $this->booking->unit->pemasaran->nomor_telepon,
                    ],
                ],
            ],
        ];
    }
}
