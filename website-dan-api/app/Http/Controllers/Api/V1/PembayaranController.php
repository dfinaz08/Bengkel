<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StatusBooking;
use App\Enums\StatusPembayaran;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\PembayaranResource;
use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Snap;

class PembayaranController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        $user = $request->user();

        $orderId = 'ORDER-' . Str::uuid();
        $pembayaran = Pembayaran::create([
            'order_id' => $orderId,
            'jumlah' => $booking->biaya,
            'status' => StatusPembayaran::MENUNGGU,
            'booking_id' => $booking->id,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $booking->biaya,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'callbacks' => [
                'finish' => url('/api/midtrans/finish'),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json([
            'token' => $snapToken,
            'pembayaranId' => (int) $pembayaran->id,
        ]);
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['booking.unit.tipe', 'booking.unit.blok', 'booking.unit.pemasaran']);

        return response()->json(new PembayaranResource($pembayaran));
    }

    public function update(Request $request)
    {
        $orderId = $request->order_id;
        $transactionStatus = $request->transaction_status;

        \Log::info('notifikasi midtrans', [$request->all()]);

        $pembayaran = Pembayaran::where('order_id', $orderId)->first();
        if (!$pembayaran)
            return response()->json([], 404);

        if ($transactionStatus === 'settlement') {
            $pembayaran->booking->update(['status' => StatusBooking::TERBAYAR]);
            $pembayaran->update(['status' => StatusPembayaran::BERHASIL]);
        } elseif ($transactionStatus === 'deny' || $transactionStatus === 'cancel' || $transactionStatus === 'expire' || $transactionStatus === 'failure') {
            $pembayaran->update(['status' => StatusPembayaran::GAGAL]);
        }

        return response()->json(['message' => 'success'], 200);
    }
}
