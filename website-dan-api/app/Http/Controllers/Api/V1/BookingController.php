<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StatusUnit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreBookingRequest;
use App\Http\Resources\Api\V1\BookingResource;
use App\Models\Booking;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $pelangganId = $request->user()->pelanggan->id;

        $daftarBooking = Booking::where('pelanggan_id', $pelangganId)
            ->with(['unit.blok', 'unit.tipe', 'unit.pemasaran', 'pembayaranBerhasil'])
            ->latest()
            ->get();

        return response()->json(BookingResource::collection($daftarBooking), 200);
    }

    public function store(StoreBookingRequest $request, Unit $unit)
    {
        $pelanggan = $request->user()->pelanggan;

        if (!$pelanggan->terverifikasi) {
            throw ValidationException::withMessages(['terverifikasi' => 'Akun anda harus terverifikasi untuk melakukan booking.']);
        }

        $booking = Booking::create([
            'biaya' => 500_000,
            'metode_pelunasan' => $request->metode_pelunasan,
            'batas_pembayaran' => now()->addDay(),
            'unit_id' => $unit->id,
            'pelanggan_id' => $pelanggan->id,
        ]);

        $unit->update(['status' => StatusUnit::TERBOOKING]);

        return response()->json(['id' => $booking->id], 201);
    }

    public function show(Booking $booking)
    {
        $booking->load(['unit.blok', 'unit.tipe', 'unit.pemasaran', 'pembayaranBerhasil']);

        return response()->json(new BookingResource($booking), 200);
    }
}
