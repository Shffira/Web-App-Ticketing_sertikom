<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    /**
     * Endpoint notifikasi Midtrans. Dua lapis pengamanan:
     * 1) signature_key harus valid, 2) status dikonfirmasi langsung ke server Midtrans.
     */
    public function notification(Request $request, PaymentService $payments): JsonResponse
    {
        $payload = $request->all();

        if (! $payments->verifySignature($payload)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $payment = Payment::where('midtrans_order_id', $payload['order_id'] ?? '')->first();

        if (! $payment) {
            return response()->json(['message' => 'Pembayaran tidak ditemukan.'], 404);
        }

        try {
            $payments->syncPayment($payment);
        } catch (\Throwable $e) {
            report($e);

            // 500 membuat Midtrans mengirim ulang notifikasinya.
            return response()->json(['message' => 'Gagal memverifikasi pembayaran.'], 500);
        }

        return response()->json(['message' => 'OK']);
    }
}
