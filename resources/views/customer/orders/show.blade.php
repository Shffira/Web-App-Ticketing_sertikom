@extends('layouts.dashboard')

@section('title', 'Pesanan '.$order->order_code)

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('customer.orders.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Kembali ke riwayat</a>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">{{ $order->order_code }}</h1>
        <x-badge :label="$order->statusLabel()" :tone="$order->statusTone()" />
    </div>
    <p class="text-slate-600">{{ $order->typeLabel() }}, kunjungan {{ $order->visit_date->translatedFormat('l, j F Y') }}</p>

    <section class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr><th class="py-2 font-semibold">Item</th><th class="py-2 font-semibold">Harga</th><th class="py-2 font-semibold">Jumlah</th><th class="py-2 text-right font-semibold">Subtotal</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @foreach ($order->items as $item)
                <tr><td class="py-3 font-bold">{{ $item->itemName() }}</td><td class="py-3">@rupiah($item->unit_price)</td><td class="py-3">{{ $item->quantity }}</td><td class="py-3 text-right">@rupiah($item->subtotal)</td></tr>
            @endforeach
            </tbody>
            <tfoot><tr><td colspan="3" class="pt-3 text-right font-bold">Total</td><td class="pt-3 text-right font-display text-xl font-semibold text-navy">@rupiah($order->total_amount)</td></tr></tfoot>
        </table>
    </section>

    @if ($order->status === 'paid' && $order->eTicket)
        <a href="{{ route('customer.etickets.show', $order->eTicket) }}" class="mt-6 inline-block rounded-xl bg-leaf px-6 py-3 font-display text-lg font-semibold text-white">Buka e-ticket</a>
    @elseif ($order->isPending())
        <section class="mt-6 rounded-2xl bg-sun p-6 text-navy-dark">
            <h2 class="font-display text-xl font-semibold">Selesaikan pembayaran</h2>
            <p class="mt-1 text-sm">E-ticket terbit otomatis setelah pembayaran Anda diverifikasi oleh server.</p>
            @if (! $clientKey)
                <p class="mt-3 rounded-lg bg-white/70 p-3 text-sm font-bold text-red-800">MIDTRANS_CLIENT_KEY belum diisi di file .env.</p>
            @endif
            <div class="mt-4 flex flex-wrap gap-3">
                <button id="payBtn" type="button" class="rounded-xl bg-navy px-6 py-3 font-display text-lg font-semibold text-white hover:bg-navy-dark disabled:opacity-60">Bayar sekarang</button>
                <button form="syncForm" class="rounded-xl border border-navy-dark/40 bg-white/70 px-6 py-3 font-bold text-navy-dark">Periksa status pembayaran</button>
            </div>
            <p id="payMsg" role="alert" class="mt-3 text-sm font-bold text-red-800"></p>
        </section>
        <form id="syncForm" method="POST" action="{{ route('customer.orders.sync', $order, false) }}">@csrf</form>
    @endif

    @if ($order->payments->isNotEmpty())
        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="font-display text-xl font-semibold text-navy">Riwayat transaksi</h2>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach ($order->payments as $p)
                    <li class="flex flex-wrap justify-between gap-2 py-2"><span class="font-bold">{{ $p->midtrans_order_id }}</span><span>{{ $p->payment_type ?? '-' }}</span><span>{{ $p->transaction_status }}</span></li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection

@if ($order->isPending())
    @push('scripts')
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        const btn = document.getElementById('payBtn'), msg = document.getElementById('payMsg');
        const syncStatus = () => document.getElementById('syncForm').submit();

        btn.addEventListener('click', async () => {
            btn.disabled = true;
            msg.textContent = '';
            try {
                const res = await fetch(@json(route('customer.orders.pay', $order, false)), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal memulai pembayaran.');

                window.snap.pay(data.token, {
                    onSuccess: syncStatus,
                    onPending: syncStatus,
                    onError: () => { msg.textContent = 'Pembayaran gagal. Silakan coba lagi.'; btn.disabled = false; },
                    onClose: () => { btn.disabled = false; },
                });
            } catch (e) {
                msg.textContent = e instanceof TypeError
                    ? 'Koneksi ke server gagal. Pastikan server masih berjalan dan alamat di browser sama dengan yang dipakai php artisan serve.'
                    : e.message;
                btn.disabled = false;
            }
        });
    </script>
    @endpush
@endif
