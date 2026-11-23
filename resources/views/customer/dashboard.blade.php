@extends('layouts.dashboard')

@section('title', 'Beranda - The Nice Park Rumpin')

@php
    $badge = [
        'Menunggu pembayaran'  => 'bg-sun-soft text-yellow-900',
        'Lunas'                => 'bg-leaf-soft text-leaf',
        'Menunggu persetujuan' => 'bg-navy-soft text-navy',
        'Ditolak'              => 'bg-red-100 text-red-800',
    ];
@endphp

@section('content')
<div class="max-w-5xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Halo, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</h1>
    <p class="text-slate-600">Mau berkunjung kapan?</p>

    {{-- Dua aksi utama pelanggan --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-2" aria-label="Pesan sekarang">
        <a href="#" class="group rounded-2xl bg-sun p-6 text-navy-dark">
            <h2 class="font-display text-2xl font-semibold">Beli tiket umum</h2>
            <p class="mt-1">Pilih tanggal kunjungan, jumlah tiket, lalu bayar online.</p>
            <span class="mt-4 inline-block rounded-xl bg-navy px-5 py-2.5 font-bold text-white group-hover:bg-navy-dark">Lihat tiket</span>
        </a>
        <a href="#" class="group rounded-2xl bg-leaf p-6 text-white">
            <h2 class="font-display text-2xl font-semibold">Ajukan paket sekolah</h2>
            <p class="mt-1 text-white/90">Kirim data rombongan. Admin akan meninjau sebelum Anda membayar.</p>
            <span class="mt-4 inline-block rounded-xl bg-white px-5 py-2.5 font-bold text-leaf">Buat pengajuan</span>
        </a>
    </section>

    {{-- E-ticket aktif --}}
    <section class="mt-8" aria-labelledby="etickets">
        <h2 id="etickets" class="font-display text-xl font-semibold text-navy">E-ticket aktif</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            @forelse ($etickets as $t)
                <article class="flex overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <div class="flex w-24 shrink-0 items-center justify-center bg-navy-soft">
                        <span class="px-2 text-center text-xs font-bold text-navy">QR<br>{{ $t['code'] }}</span>
                    </div>
                    <div class="flex-1 border-l-2 border-dashed border-slate-300 p-4">
                        <p class="font-bold">{{ $t['name'] }}</p>
                        <p class="text-sm text-slate-600">Kunjungan {{ $t['date'] }}, {{ $t['qty'] }} orang</p>
                        <a href="#" class="mt-2 inline-block text-sm font-bold text-navy underline underline-offset-2">Buka e-ticket</a>
                    </div>
                </article>
            @empty
                <p class="sm:col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                    Belum ada e-ticket. E-ticket muncul setelah pembayaran Anda diverifikasi.
                </p>
            @endforelse
        </div>
    </section>

    {{-- Riwayat --}}
    <section class="mt-8 rounded-2xl bg-white border border-slate-200 p-6" aria-labelledby="history">
        <div class="flex items-center justify-between">
            <h2 id="history" class="font-display text-xl font-semibold text-navy">Pesanan terakhir</h2>
            <a href="#" class="text-sm font-bold text-navy underline underline-offset-2">Lihat riwayat</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-500"><tr>
                    <th class="py-2 pr-3 font-semibold">Kode</th>
                    <th class="py-2 pr-3 font-semibold">Jenis</th>
                    <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                    <th class="py-2 pr-3 font-semibold">Total</th>
                    <th class="py-2 font-semibold">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $o)
                    <tr>
                        <td class="py-3 pr-3 font-bold">{{ $o['code'] }}</td>
                        <td class="py-3 pr-3">{{ $o['type'] }}</td>
                        <td class="py-3 pr-3">{{ $o['date'] }}</td>
                        <td class="py-3 pr-3">Rp {{ number_format($o['total'], 0, ',', '.') }}</td>
                        <td class="py-3"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $badge[$o['status']] ?? 'bg-slate-100' }}">{{ $o['status'] }}</span></td>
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
