<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentService
{
    private function configure(): void
    {
        $serverKey = trim((string) config('services.midtrans.server_key', ''));
        $isProduction = (bool) config('services.midtrans.is_production', false);

        if ($serverKey === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum terbaca. Periksa file .env dan config/services.php.');
        }

        // Cegah penggunaan pasangan key dari environment yang berbeda.
        $hasSandboxPrefix = str_starts_with($serverKey, 'SB-Mid-server-');
        $hasProductionPrefix = str_starts_with($serverKey, 'Mid-server-');

        if ((! $isProduction && ! $hasSandboxPrefix) || ($isProduction && (! $hasProductionPrefix || $hasSandboxPrefix))) {
            throw new \RuntimeException(
                $isProduction
                    ? 'Environment Production aktif, tetapi Server Key bukan key Production.'
                    : 'Environment Sandbox aktif, tetapi Server Key bukan key Sandbox (SB-Mid-server-...).'
            );
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = $isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /** Mengambil (atau membuat) Snap token untuk pesanan yang belum dibayar. */
    public function createSnapToken(Order $order): Payment
    {
        if ((int) $order->total_amount < 1) {
            throw new \RuntimeException('Total pesanan harus lebih dari Rp 0 untuk dibayar lewat Midtrans.');
        }

        // Snap token berlaku 24 jam (sesuai 'expiry' di bawah). Token yang hampir habis tidak dipakai ulang,
        // karena popup akan menampilkan error "token expired".
        $existing = $order->payments()
            ->where('transaction_status', 'pending')
            ->whereNotNull('snap_token')
            ->where('created_at', '>', now()->subHours(23))
            ->latest('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        $order->loadMissing(['user', 'items.ticket', 'items.schoolPackage']);

        $attempt = $order->payments()->count() + 1;
        do {
            $midtransOrderId = $order->order_code.'-'.$attempt++;
        } while (Payment::where('midtrans_order_id', $midtransOrderId)->exists());

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) $order->total_amount,
            ],
            'expiry' => ['unit' => 'hours', 'duration' => 24],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->id,
                'price' => (int) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'name' => Str::limit($item->itemName(), 45, ''),
            ])->all(),
        ];

        $this->configure();
        $token = Snap::getSnapToken($params);

        return $order->payments()->create([
            'midtrans_order_id' => $midtransOrderId,
            'snap_token' => $token,
            'gross_amount' => $order->total_amount,
            'transaction_status' => 'pending',
        ]);
    }

    /** Memeriksa signature_key pada notifikasi Midtrans. */
    public function verifySignature(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '')
            .($payload['status_code'] ?? '')
            .($payload['gross_amount'] ?? '')
            .trim((string) config('services.midtrans.server_key'))
        );

        return hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }

    /** Menanyakan status transaksi langsung ke server Midtrans (bukan percaya input pengguna). */
    public function fetchStatus(string $midtransOrderId): object
    {
        $this->configure();

        try {
            return (object) Transaction::status($midtransOrderId);
            } catch (\Exception $e) {
            // Snap token sudah dibuat tetapi pelanggan belum memilih metode bayar:
            // Midtrans membalas 404 "Transaction doesn't exist". Itu berarti masih menunggu, bukan error.
            if ((int) $e->getCode() === 404) {
                return (object) ['transaction_status' => 'pending'];
            }

            throw $e;
        }
    }

    public function syncPayment(Payment $payment): Payment
    {
        return $this->applyStatus($payment, $this->fetchStatus($payment->midtrans_order_id));
    }

    /**
     * Menerapkan status dari Midtrans. Aman dipanggil berulang (idempotent):
     * e-ticket hanya terbit satu kali, dan hanya jika status lunas + nominal cocok.
     */
    public function applyStatus(Payment $payment, object $status): Payment
    {
        return DB::transaction(function () use ($payment, $status) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $order = Order::whereKey($payment->order_id)->lockForUpdate()->firstOrFail();

            $transactionStatus = (string) ($status->transaction_status ?? 'pending');
            $fraudStatus = $status->fraud_status ?? null;

            $payment->fill([
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $status->payment_type ?? $payment->payment_type,
                'transaction_id' => $status->transaction_id ?? $payment->transaction_id,
            ]);

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid) {
                $paidAmount = (int) round((float) ($status->gross_amount ?? 0));

                if ($paidAmount !== (int) $order->total_amount) {
                    Log::warning('Nominal pembayaran tidak cocok', [
                        'order' => $order->order_code,
                        'dibayar' => $paidAmount,
                        'seharusnya' => $order->total_amount,
                    ]);
                    $payment->save();

                    return $payment;
                }

                $payment->paid_at ??= now();

                if ($order->status === 'pending') {
                    $order->update(['status' => 'paid']);
                }

                if ($order->status === 'paid') {
                    ETicket::firstOrCreate(
                        ['order_id' => $order->id],
                        ['ticket_code' => 'ET-'.strtoupper(Str::random(10)), 'issued_at' => now()]
                    );
                }
            }

            $payment->save();

            return $payment;
        });
    }
}