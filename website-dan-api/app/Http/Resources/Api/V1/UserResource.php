<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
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
            'nama' => $this->name,
            'email' => $this->email,
            'foto' => asset(Storage::url($this->pelanggan?->foto)),
            'profilTerlengkapi' => $this->pelanggan()->exists(),
            'terverifikasi' => $this->pelanggan?->terverifikasi ?? false,
        ];
    }
}
