@extends('layouts.dashboard')

@section('title', 'Beranda - The Nice Park Rumpin')

@section('content')
<div class="max-w-5xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Halo, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</h1>
    <p class="text-slate-600">Mau berkunjung kapan?</p>

    <section class="mt-6 grid gap-4 sm:grid-cols-2" aria-label="Pesan sekarang">
        <a href="{{ route('customer.catalog.index') }}" class="group glass-sun rounded-2xl p-6 text-navy-dark">
            <h2 class="font-display text-2xl font-semibold">Beli tiket umum</h2>
            <p class="mt-1">Pilih tanggal kunjungan, jumlah tiket, lalu bayar online.</p>
            <span class="mt-4 inline-block rounded-xl bg-navy px-5 py-2.5 font-bold text-white group-hover:bg-navy-dark">Lihat tiket</span>
        </a>
        <a href="{{ route('customer.applications.create') }}" class="group glass-leaf rounded-2xl p-6 text-white">
            <h2 class="font-display text-2xl font-semibold">Ajukan paket sekolah</h2>
            <p class="mt-1 text-white/90">Kirim data rombongan. Admin akan meninjau sebelum Anda membayar.</p>
            <span class="mt-4 inline-block rounded-xl bg-white px-5 py-2.5 font-bold text-leaf">Buat pengajuan</span>
        </a>
    </section>

    <section class="mt-8" aria-labelledby="etickets">
        <h2 id="etickets" class="font-display text-xl font-semibold text-navy">E-ticket aktif</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            @forelse ($etickets as $t)
                <article class="glass flex overflow-hidden rounded-2xl">
                    <div class="flex w-24 shrink-0 items-center justify-center bg-navy/10 px-2 text-center text-xs font-bold text-navy">{{ $t->ticket_code }}</div>
                    <div class="flex-1 border-l-2 border-dashed border-slate-300 p-4">
                        <p class="font-bold">{{ $t->order->items->map(fn ($i) => $i->itemName())->join(', ') }}</p>
                        <p class="text-sm text-slate-600">Kunjungan {{ $t->order->visit_date->translatedFormat('j F Y') }}, {{ $t->order->items->sum('quantity') }} orang</p>
                        <a href="{{ route('customer.etickets.show', $t) }}" class="mt-2 inline-block text-sm font-bold text-navy underline underline-offset-2">Buka e-ticket</a>
                    </div>
                </article>
            @empty
                <p class="glass rounded-2xl p-8 text-center text-slate-600 sm:col-span-2">
                    Belum ada e-ticket aktif. E-ticket muncul setelah pembayaran Anda diverifikasi.
                </p>
            @endforelse
        </div>
    </section>

    @if ($applications->isNotEmpty())
        <section class="mt-8 glass rounded-2xl p-6" aria-labelledby="apps">
            <div class="flex items-center justify-between">
                <h2 id="apps" class="font-display text-xl font-semibold text-navy">Pengajuan sekolah</h2>
                <a href="{{ route('customer.applications.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Lihat semua</a>
            </div>
            <ul class="mt-3 divide-y divide-white/70">
                @foreach ($applications as $a)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                        <a href="{{ route('customer.applications.show', $a) }}" class="font-bold underline underline-offset-2">{{ $a->school_name }}</a>
                        <span class="text-sm text-slate-600">{{ $a->schoolPackage->name }}, {{ $a->visit_date->translatedFormat('j M Y') }}</span>
                        <x-badge :label="$a->statusLabel()" :tone="$a->statusTone()" />
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-8 glass rounded-2xl p-6" aria-labelledby="history">
        <div class="flex items-center justify-between">
            <h2 id="history" class="font-display text-xl font-semibold text-navy">Pesanan terakhir</h2>
            <a href="{{ route('customer.orders.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Lihat riwayat</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-600"><tr>
                    <th class="py-2 pr-3 font-semibold">Kode</th>
                    <th class="py-2 pr-3 font-semibold">Jenis</th>
                    <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                    <th class="py-2 pr-3 font-semibold">Total</th>
                    <th class="py-2 font-semibold">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-white/70">
                @forelse ($orders as $o)
                    <tr>
                        <td class="py-3 pr-3 font-bold"><a href="{{ route('customer.orders.show', $o) }}" class="underline underline-offset-2">{{ $o->order_code }}</a></td>
                        <td class="py-3 pr-3">{{ $o->typeLabel() }}</td>
                        <td class="py-3 pr-3">{{ $o->visit_date->translatedFormat('j M Y') }}</td>
                        <td class="py-3 pr-3">@rupiah($o->total_amount)</td>
                        <td class="py-3"><x-badge :label="$o->statusLabel()" :tone="$o->statusTone()" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-500">Anda belum punya pesanan. Mulai dengan membeli tiket.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
