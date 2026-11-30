@extends('layouts.dashboard')

@section('title', 'Detail pesanan - Admin')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Kembali ke daftar</a>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">{{ $order->order_code }}</h1>
        <x-badge :label="$order->statusLabel()" :tone="$order->statusTone()" />
    </div>

    <dl class="mt-6 grid gap-x-6 gap-y-4 rounded-2xl border border-slate-200 bg-white p-6 sm:grid-cols-2">
        <div><dt class="text-sm text-slate-500">Pelanggan</dt><dd class="font-bold">{{ $order->user->name }} ({{ $order->user->email }})</dd></div>
        <div><dt class="text-sm text-slate-500">Jenis</dt><dd class="font-bold">{{ $order->typeLabel() }}</dd></div>
        <div><dt class="text-sm text-slate-500">Tanggal kunjungan</dt><dd class="font-bold">{{ $order->visit_date->translatedFormat('l, j F Y') }}</dd></div>
        <div><dt class="text-sm text-slate-500">Dipesan</dt><dd class="font-bold">{{ $order->created_at->translatedFormat('j M Y, H:i') }}</dd></div>
        <div><dt class="text-sm text-slate-500">E-ticket</dt><dd class="font-bold">{{ $order->eTicket?->ticket_code ?? 'Belum terbit' }}</dd></div>
        @if ($order->schoolApplication)
            <div><dt class="text-sm text-slate-500">Sekolah</dt><dd class="font-bold"><a class="underline underline-offset-2" href="{{ route('admin.applications.show', $order->schoolApplication) }}">{{ $order->schoolApplication->school_name }}</a></dd></div>
        @endif
    </dl>

    <section class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="font-display text-xl font-semibold text-navy">Rincian</h2>
        <table class="mt-3 w-full text-left text-sm">
            <thead class="text-slate-500"><tr><th class="py-2 font-semibold">Item</th><th class="py-2 font-semibold">Harga</th><th class="py-2 font-semibold">Jumlah</th><th class="py-2 text-right font-semibold">Subtotal</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @foreach ($order->items as $item)
                <tr><td class="py-3 font-bold">{{ $item->itemName() }}</td><td class="py-3">@rupiah($item->unit_price)</td><td class="py-3">{{ $item->quantity }}</td><td class="py-3 text-right">@rupiah($item->subtotal)</td></tr>
            @endforeach
            </tbody>
            <tfoot><tr><td colspan="3" class="pt-3 text-right font-bold">Total</td><td class="pt-3 text-right font-display text-xl font-semibold text-navy">@rupiah($order->total_amount)</td></tr></tfoot>
        </table>
    </section>

    <section class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="font-display text-xl font-semibold text-navy">Riwayat pembayaran</h2>
        <table class="mt-3 w-full text-left text-sm">
            <thead class="text-slate-500"><tr><th class="py-2 font-semibold">ID Midtrans</th><th class="py-2 font-semibold">Metode</th><th class="py-2 font-semibold">Status</th><th class="py-2 font-semibold">Dibayar</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($order->payments as $p)
                <tr><td class="py-3 font-bold">{{ $p->midtrans_order_id }}</td><td class="py-3">{{ $p->payment_type ?? '-' }}</td><td class="py-3">{{ $p->transaction_status }}</td><td class="py-3">{{ $p->paid_at?->translatedFormat('j M Y, H:i') ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="4" class="py-6 text-center text-slate-500">Belum ada transaksi pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
