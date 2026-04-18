<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UnitResource extends JsonResource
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
            'nama' => $this->nama,
            'foto' => asset(Storage::url($this->foto)),
            'status' => $this->status,
            'tipe' => [
                'nama' => $this->tipe->nama,
                'ringkasan' => strip_tags($this->tipe->ringkasan),
                'harga' => (int) $this->tipe->harga,
            ],
            'blok' => [
                'id' => (int) $this->blok->id,
                'nama' => $this->blok->nama,
            ],
            'pemasaran' => [
                'nama' => $this->pemasaran->nama,
                'foto' => asset(Storage::url($this->pemasaran->foto)),
                'nomorTelepon' => $this->pemasaran->nomor_telepon,
            ],

            'daftarFasilitas' => collect($this->tipe->daftarFasilitas)->map(fn($fasilitas) => [
                'nama' => $fasilitas->nama,
                'foto' => asset(Storage::url($fasilitas->foto)),
                'deskripsi' => strip_tags($fasilitas->deskripsi),
            ]),

            'daftarGaleri' => collect($this->daftarGaleri)->map(fn($galeri) => [
                'judul' => $galeri->judul,
                'foto' => asset(Storage::url($galeri->foto)),
                'ringkasan' => strip_tags($galeri->ringkasan),
            ]),
        ];
    }
}
