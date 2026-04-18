<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StatusUnit;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TipeResource;
use App\Models\Tipe;

class TipeController extends Controller
{
    public function show(Tipe $tipe)
    {
        $tipe->load([
            'daftarFasilitas',
            'daftarUnit' => fn($query) => $query->where('status', StatusUnit::TERSEDIA)->with('blok'),
            'daftarGaleri'
        ]);

        return response()->json(new TipeResource($tipe), 200);
    }
}
