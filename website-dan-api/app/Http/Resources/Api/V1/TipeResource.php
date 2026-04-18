<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TipeResource extends JsonResource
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
            'ringkasan' => strip_tags($this->ringkasan),
            'harga' => (int) $this->harga,
            'luasBangunan' => (float) $this->luas_bangunan,
            'luasTanah' => (float) $this->luas_tanah,

            'daftarFasilitas' => collect($this->daftarFasilitas)->map(fn($fasilitas) => [
                'nama' => $fasilitas->nama,
                'foto' => asset(Storage::url($fasilitas->foto)),
                'deskripsi' => strip_tags($fasilitas->deskripsi),
            ]),

            'daftarUnit' => collect($this->daftarUnit)->map(fn($unit) => [
                'id' => (int) $unit->id,
                'nama' => $unit->nama,
                'foto' => asset(Storage::url($unit->foto)),
                'tipe' => [
                    'nama' => $this->nama,
                    'harga' => (int) $this->harga,
                ],
                'blok' => [
                    'id' => (int) $unit->blok->id,
                    'nama' => $unit->blok->nama,
                ],
            ]),

            'daftarGaleri' => collect($this->daftarGaleri)->map(fn($galeri) => [
                'judul' => $galeri->judul,
                'foto' => asset(Storage::url($galeri->foto)),
                'ringkasan' => strip_tags($galeri->ringkasan),
            ]),
        ];
    }
}
