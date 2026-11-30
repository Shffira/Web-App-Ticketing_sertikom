@extends('layouts.dashboard')

@section('title', 'Dashboard admin - The Nice Park Rumpin')

@section('content')
<div class="max-w-6xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Ringkasan hari ini</h1>
    <p class="text-slate-600">{{ now()->translatedFormat('l, j F Y') }}</p>

    <section class="mt-6 rounded-2xl bg-sun p-6 text-navy-dark" aria-labelledby="todo">
        <h2 id="todo" class="font-display text-xl font-semibold">Perlu ditindaklanjuti</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('admin.applications.index', ['status' => 'pending']) }}" class="rounded-xl bg-white/70 px-5 py-4 transition-colors hover:bg-white">
                <span class="block font-display text-4xl font-bold">{{ $stats['applications_pending'] }}</span>
                <span class="font-semibold">pengajuan sekolah menunggu persetujuan</span>
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="rounded-xl bg-white/70 px-5 py-4 transition-colors hover:bg-white">
                <span class="block font-display text-4xl font-bold">{{ $stats['orders_pending'] }}</span>
                <span class="font-semibold">pesanan menunggu pembayaran</span>
            </a>
        </div>
    </section>

    <section class="mt-6 grid grid-cols-2 lg:grid-cols-4 divide-x divide-slate-200 rounded-2xl border border-slate-200 bg-white" aria-label="Statistik">
        <div class="p-5"><p class="text-sm text-slate-500">Tiket terjual hari ini</p><p class="font-display text-3xl font-semibold text-navy">{{ number_format($stats['tickets_today'], 0, ',', '.') }}</p></div>
        <div class="p-5"><p class="text-sm text-slate-500">Pesanan bulan ini</p><p class="font-display text-3xl font-semibold text-navy">{{ number_format($stats['orders_month'], 0, ',', '.') }}</p></div>
        <div class="p-5"><p class="text-sm text-slate-500">Pendapatan bulan ini</p><p class="font-display text-2xl font-semibold text-leaf lg:text-3xl">@rupiah($stats['revenue_month'])</p></div>
        <div class="p-5"><p class="text-sm text-slate-500">Pelanggan terdaftar</p><p class="font-display text-3xl font-semibold text-navy">{{ number_format($stats['customers'], 0, ',', '.') }}</p></div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6" aria-labelledby="apps">
            <div class="flex items-center justify-between">
                <h2 id="apps" class="font-display text-xl font-semibold text-navy">Pengajuan sekolah menunggu</h2>
                <a href="{{ route('admin.applications.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Lihat semua</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-500"><tr>
                        <th class="py-2 pr-3 font-semibold">Sekolah</th>
                        <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                        <th class="py-2 pr-3 font-semibold">Peserta</th>
                        <th class="py-2 font-semibold"><span class="sr-only">Tindakan</span></th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse ($applications as $a)
                        <tr>
                            <td class="py-3 pr-3 font-bold">{{ $a->school_name }}<span class="block font-normal text-slate-500">{{ $a->schoolPackage->name }}</span></td>
                            <td class="py-3 pr-3">{{ $a->visit_date->translatedFormat('j M Y') }}</td>
                            <td class="py-3 pr-3">{{ $a->participant_count }}</td>
                            <td class="py-3"><a href="{{ route('admin.applications.show', $a) }}" class="rounded-lg bg-navy px-3 py-1.5 font-bold text-white">Tinjau</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-500">Tidak ada pengajuan yang menunggu.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6" aria-labelledby="orders">
            <div class="flex items-center justify-between">
                <h2 id="orders" class="font-display text-xl font-semibold text-navy">Pesanan terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Lihat semua</a>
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
                            <td class="py-3 pr-3 font-bold"><a href="{{ route('admin.orders.show', $o) }}" class="underline underline-offset-2">{{ $o->order_code }}</a></td>
                            <td class="py-3 pr-3">{{ $o->user->name }}</td>
                            <td class="py-3 pr-3">@rupiah($o->total_amount)</td>
                            <td class="py-3"><x-badge :label="$o->statusLabel()" :tone="$o->statusTone()" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada pesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
