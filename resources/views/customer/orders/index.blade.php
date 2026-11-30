@extends('layouts.dashboard')

@section('title', 'Riwayat pesanan - The Nice Park Rumpin')

@section('content')
<div class="max-w-5xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Riwayat pesanan</h1>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr>
                <th class="py-2 pr-3 font-semibold">Kode</th>
                <th class="py-2 pr-3 font-semibold">Isi pesanan</th>
                <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                <th class="py-2 pr-3 font-semibold">Total</th>
                <th class="py-2 pr-3 font-semibold">Status</th>
                <th class="py-2 font-semibold"><span class="sr-only">Tindakan</span></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $o)
                <tr>
                    <td class="py-3 pr-3 font-bold">{{ $o->order_code }}</td>
                    <td class="py-3 pr-3">{{ $o->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}</td>
                    <td class="py-3 pr-3">{{ $o->visit_date->translatedFormat('j M Y') }}</td>
                    <td class="py-3 pr-3">@rupiah($o->total_amount)</td>
                    <td class="py-3 pr-3"><x-badge :label="$o->statusLabel()" :tone="$o->statusTone()" /></td>
                    <td class="py-3 whitespace-nowrap">
                        <a href="{{ route('customer.orders.show', $o) }}" class="font-bold text-navy underline underline-offset-2">{{ $o->isPending() ? 'Bayar' : 'Detail' }}</a>
                        @if ($o->eTicket)
                            <a href="{{ route('customer.etickets.show', $o->eTicket) }}" class="ml-3 font-bold text-leaf underline underline-offset-2">E-ticket</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-500">Anda belum punya pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
