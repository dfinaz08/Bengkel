<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UnitResource;
use App\Models\Unit;

class UnitController extends Controller
{
    public function show(Unit $unit)
    {
        $unit->load(['tipe.daftarFasilitas', 'blok', 'pemasaran', 'daftarGaleri']);

        return response()->json(new UnitResource($unit), 200);
    }
}
