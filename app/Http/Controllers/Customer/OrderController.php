<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.ticket', 'items.schoolPackage', 'eTicket'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function store(Request $request, OrderService $orders)
    {
        $data = $request->validate([
            'visit_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        // Hanya ticket_id dan jumlah yang dipakai. Harga selalu dihitung server.
        $order = $orders->createTicketOrder($request->user(), $data['visit_date'], $data['quantities']);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Pesanan dibuat. Silakan lanjutkan ke pembayaran.');
    }

    public function show(Order $order)
    {
        $this->authorizeOwner($order);

        $order->load(['items.ticket', 'items.schoolPackage', 'payments', 'eTicket', 'schoolApplication']);

        return view('customer.orders.show', [
            'order' => $order,
            'clientKey' => config('services.midtrans.client_key'),
            'snapUrl' => config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js',
        ]);
    }

    /** Membuat Snap token untuk popup pembayaran Midtrans. */
    public function pay(Order $order, PaymentService $payments): JsonResponse
    {
        $this->authorizeOwner($order);

        if (! $order->isPending()) {
            return response()->json(['message' => 'Pesanan ini tidak bisa dibayar lagi.'], 422);
        }

        try {
            $payment = $payments->createSnapToken($order);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => config('app.debug')
                    ? 'Midtrans: '.$e->getMessage()
                    : 'Gagal terhubung ke Midtrans. Periksa Server Key di file .env.',
            ], 502);
        }

        return response()->json(['token' => $payment->snap_token]);
    }

    /** Memeriksa status pembayaran ke Midtrans lalu menerbitkan e-ticket bila sudah lunas. */
    public function sync(Order $order, PaymentService $payments)
    {
        $this->authorizeOwner($order);

        $payment = $order->payments()->latest('id')->first();

        if (! $payment) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Belum ada transaksi pembayaran untuk pesanan ini.');
        }

        try {
            $payments->syncPayment($payment);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Status pembayaran belum bisa diperiksa. Coba lagi beberapa saat.');
        }

        $order->refresh();

        return redirect()->route('customer.orders.show', $order)->with(
            $order->status === 'paid' ? 'success' : 'error',
            $order->status === 'paid'
                ? 'Pembayaran berhasil diverifikasi. E-ticket Anda sudah terbit.'
                : 'Pembayaran belum lunas. Selesaikan pembayaran, lalu periksa status lagi.'
        );
    }

    private function authorizeOwner(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Pesanan ini bukan milik Anda.');
    }
}
