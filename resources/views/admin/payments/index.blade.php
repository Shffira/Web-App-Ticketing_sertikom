@extends('layouts.dashboard')

@section('title', 'Pembayaran - Admin')

@section('content')
<div class="max-w-6xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Pembayaran</h1>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr>
                <th class="py-2 pr-3 font-semibold">ID Midtrans</th>
                <th class="py-2 pr-3 font-semibold">Pelanggan</th>
                <th class="py-2 pr-3 font-semibold">Nominal</th>
                <th class="py-2 pr-3 font-semibold">Metode</th>
                <th class="py-2 pr-3 font-semibold">Status</th>
                <th class="py-2 font-semibold">Waktu bayar</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($payments as $p)
                <tr>
                    <td class="py-3 pr-3 font-bold"><a href="{{ route('admin.orders.show', $p->order) }}" class="underline underline-offset-2">{{ $p->midtrans_order_id }}</a></td>
                    <td class="py-3 pr-3">{{ $p->order->user->name }}</td>
                    <td class="py-3 pr-3">@rupiah($p->gross_amount)</td>
                    <td class="py-3 pr-3">{{ $p->payment_type ?? '-' }}</td>
                    <td class="py-3 pr-3"><x-badge :label="$p->transaction_status" :tone="in_array($p->transaction_status, ['settlement', 'capture']) ? 'leaf' : ($p->transaction_status === 'pending' ? 'sun' : 'red')" /></td>
                    <td class="py-3">{{ $p->paid_at?->translatedFormat('j M Y, H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-500">Belum ada transaksi pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
