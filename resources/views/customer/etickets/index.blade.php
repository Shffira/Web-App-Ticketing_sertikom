@extends('layouts.dashboard')

@section('title', 'E-ticket saya - The Nice Park Rumpin')

@section('content')
<div class="max-w-4xl">
    <h1 class="font-display text-3xl font-semibold text-navy">E-ticket saya</h1>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        @forelse ($etickets as $t)
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $t->ticket_code }}</p>
                <p class="mt-1 font-bold">{{ $t->order->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}</p>
                <p class="text-sm text-slate-600">Kunjungan {{ $t->order->visit_date->translatedFormat('j F Y') }}</p>
                <a href="{{ route('customer.etickets.show', $t) }}" class="mt-3 inline-block rounded-xl bg-navy px-4 py-2 font-bold text-white">Buka e-ticket</a>
            </article>
        @empty
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 sm:col-span-2">Belum ada e-ticket. E-ticket terbit setelah pembayaran terverifikasi.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $etickets->links() }}</div>
</div>
@endsection
