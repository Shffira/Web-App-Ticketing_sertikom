@extends('layouts.dashboard')

@section('title', 'Pesanan - Admin')

@section('content')
<div class="max-w-6xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Pesanan</h1>

    <form method="GET" class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="q" class="block text-sm font-bold text-slate-700">Cari kode pesanan</label>
            <input id="q" name="q" value="{{ $search }}" class="mt-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5" placeholder="TNP-...">
        </div>
        <div>
            <label for="status" class="block text-sm font-bold text-slate-700">Status</label>
            <select id="status" name="status" class="mt-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5">
                <option value="">Semua</option>
                @foreach (\App\Models\Order::LABELS as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-xl bg-navy px-5 py-2.5 font-bold text-white">Terapkan</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr>
                <th class="py-2 pr-3 font-semibold">Kode</th>
                <th class="py-2 pr-3 font-semibold">Pelanggan</th>
                <th class="py-2 pr-3 font-semibold">Isi pesanan</th>
                <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                <th class="py-2 pr-3 font-semibold">Total</th>
                <th class="py-2 pr-3 font-semibold">Status</th>
                <th class="py-2 font-semibold">E-ticket</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $o)
                <tr>
                    <td class="py-3 pr-3 font-bold"><a href="{{ route('admin.orders.show', $o) }}" class="underline underline-offset-2">{{ $o->order_code }}</a></td>
                    <td class="py-3 pr-3">{{ $o->user->name }}</td>
                    <td class="py-3 pr-3">{{ $o->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}</td>
                    <td class="py-3 pr-3">{{ $o->visit_date->translatedFormat('j M Y') }}</td>
                    <td class="py-3 pr-3">@rupiah($o->total_amount)</td>
                    <td class="py-3 pr-3"><x-badge :label="$o->statusLabel()" :tone="$o->statusTone()" /></td>
                    <td class="py-3">{{ $o->eTicket?->ticket_code ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="py-8 text-center text-slate-500">Tidak ada pesanan yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
