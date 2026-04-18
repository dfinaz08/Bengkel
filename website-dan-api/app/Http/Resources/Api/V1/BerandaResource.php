<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BerandaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'daftarTipe' => collect($this['daftarTipe'])->map(fn($tipe) => [
                'id' => (int) $tipe->id,
                'nama' => $tipe->nama,
                'foto' => asset(Storage::url($tipe->foto)),
                'ringkasan' => strip_tags($tipe->ringkasan),
                'harga' => (int) $tipe->harga,
                'luasBangunan' => (float) $tipe->luas_bangunan,
                'luasTanah' => (float) $tipe->luas_tanah,
            ]),

            'daftarBlok' => [
                ['id' => 'semua', 'nama' => 'Semua'],
                ...collect($this['daftarBlok'])->map(fn($blok) => [
                    'id' => (int) $blok->id,
                    'nama' => $blok->nama,
                ]),
            ],

            'daftarUnit' => collect($this['daftarUnit'])->map(fn($unit) => [
                'id' => (int) $unit->id,
                'nama' => $unit->nama,
                'foto' => asset(Storage::url($unit->foto)),
                'status' => $unit->status,
                'tipe' => [
                    'nama' => $unit->tipe->nama,
                    'harga' => (int) $unit->tipe->harga,
                ],
                'blok' => [
                    'id' => (int) $unit->blok->id,
                    'nama' => $unit->blok->nama,
                ],
            ]),
        ];
    }
}
