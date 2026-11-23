@extends('layouts.dashboard')

@section('title', 'Dashboard admin - The Nice Park Rumpin')

@php
    $badge = [
        'Menunggu' => 'bg-sun-soft text-yellow-900',
        'Lunas'    => 'bg-leaf-soft text-leaf',
        'Diproses' => 'bg-navy-soft text-navy',
        'Ditolak'  => 'bg-red-100 text-red-800',
    ];
@endphp

@section('content')
<div class="max-w-6xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Ringkasan hari ini</h1>
    <p class="text-slate-600">{{ now()->translatedFormat('l, j F Y') }}</p>

    {{-- Hal yang perlu ditindaklanjuti admin --}}
    <section class="mt-6 rounded-2xl bg-sun p-6 text-navy-dark" aria-labelledby="todo">
        <h2 id="todo" class="font-display text-xl font-semibold">Perlu ditindaklanjuti</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <a href="#" class="rounded-xl bg-white/70 px-5 py-4 hover:bg-white transition-colors">
                <span class="block font-display text-4xl font-bold">{{ $stats['proposals_pending'] }}</span>
                <span class="font-semibold">pengajuan sekolah menunggu persetujuan</span>
            </a>
            <a href="#" class="rounded-xl bg-white/70 px-5 py-4 hover:bg-white transition-colors">
                <span class="block font-display text-4xl font-bold">{{ $stats['payments_pending'] }}</span>
                <span class="font-semibold">pembayaran menunggu verifikasi</span>
            </a>
        </div>
    </section>

    {{-- Angka utama --}}
    <section class="mt-6 grid grid-cols-2 lg:grid-cols-4 divide-x divide-slate-200 rounded-2xl bg-white border border-slate-200" aria-label="Statistik">
        <div class="p-5"><p class="text-sm text-slate-500">Tiket terjual hari ini</p><p class="font-display text-3xl font-semibold text-navy">{{ number_format($stats['tickets_today']) }}</p></div>
        <div class="p-5"><p class="text-sm text-slate-500">Pesanan bulan ini</p><p class="font-display text-3xl font-semibold text-navy">{{ number_format($stats['orders_month']) }}</p></div>
        <div class="p-5"><p class="text-sm text-slate-500">Pendapatan bulan ini</p><p class="font-display text-2xl lg:text-3xl font-semibold text-leaf">Rp {{ number_format($stats['revenue_month'], 0, ',', '.') }}</p></div>
        <div class="p-5"><p class="text-sm text-slate-500">Pelanggan terdaftar</p><p class="font-display text-3xl font-semibold text-navy">{{ number_format($stats['customers']) }}</p></div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        {{-- Pengajuan sekolah --}}
        <section class="rounded-2xl bg-white border border-slate-200 p-6" aria-labelledby="proposals">
            <div class="flex items-center justify-between">
                <h2 id="proposals" class="font-display text-xl font-semibold text-navy">Pengajuan sekolah terbaru</h2>
                <a href="#" class="text-sm font-bold text-navy underline underline-offset-2">Lihat semua</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-500"><tr>
                        <th class="py-2 pr-3 font-semibold">Sekolah</th>
                        <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                        <th class="py-2 pr-3 font-semibold">Peserta</th>
                        <th class="py-2 font-semibold">Tindakan</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse ($proposals as $p)
                        <tr>
                            <td class="py-3 pr-3 font-bold">{{ $p['school'] }}<span class="block font-normal text-slate-500">{{ $p['pic'] }}</span></td>
                            <td class="py-3 pr-3">{{ $p['date'] }}</td>
                            <td class="py-3 pr-3">{{ $p['participants'] }}</td>
                            <td class="py-3 whitespace-nowrap">
                                <a href="#" class="rounded-lg bg-leaf px-3 py-1.5 font-bold text-white">Setujui</a>
                                <a href="#" class="ml-1 rounded-lg border border-red-300 px-3 py-1.5 font-bold text-red-700">Tolak</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada pengajuan yang menunggu.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Pesanan terbaru --}}
        <section class="rounded-2xl bg-white border border-slate-200 p-6" aria-labelledby="orders">
            <div class="flex items-center justify-between">
                <h2 id="orders" class="font-display text-xl font-semibold text-navy">Pesanan terbaru</h2>
                <a href="#" class="text-sm font-bold text-navy underline underline-offset-2">Lihat semua</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-500"><tr>
                        <th class="py-2 pr-3 font-semibold">Kode</th>
                        <th class="py-2 pr-3 font-semibold">Pelanggan</th>
                        <th class="py-2 pr-3 font-semibold">Total</th>
                        <th class="py-2 font-semibold">Status</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $o)
                        <tr>
                            <td class="py-3 pr-3 font-bold">{{ $o['code'] }}</td>
                            <td class="py-3 pr-3">{{ $o['customer'] }}</td>
                            <td class="py-3 pr-3">Rp {{ number_format($o['total'], 0, ',', '.') }}</td>
                            <td class="py-3"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $badge[$o['status']] ?? 'bg-slate-100' }}">{{ $o['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada pesanan hari ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
