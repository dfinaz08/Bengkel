<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StatusUnit;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BerandaResource;
use App\Models\Blok;
use App\Models\Tipe;
use App\Models\Unit;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $daftarTipe = Tipe::all();
        $daftarBlok = Blok::all();
        $daftarUnit = Unit::with(['tipe', 'blok'])
            ->where('status', StatusUnit::TERSEDIA)
            ->get();

        return response()->json(new BerandaResource([
            'daftarTipe' => $daftarTipe,
            'daftarBlok' => $daftarBlok,
            'daftarUnit' => $daftarUnit,
        ]), 200);
    }
}
