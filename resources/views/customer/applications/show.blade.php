@extends('layouts.dashboard')

@section('title', 'Pengajuan '.$application->school_name)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('customer.applications.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Kembali ke daftar</a>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">{{ $application->school_name }}</h1>
        <x-badge :label="$application->statusLabel()" :tone="$application->statusTone()" />
    </div>

    <dl class="mt-6 grid gap-x-6 gap-y-4 rounded-2xl border border-slate-200 bg-white p-6 sm:grid-cols-2">
        <div><dt class="text-sm text-slate-500">Paket</dt><dd class="font-bold">{{ $application->schoolPackage->name }}</dd></div>
        <div><dt class="text-sm text-slate-500">Tanggal kunjungan</dt><dd class="font-bold">{{ $application->visit_date->translatedFormat('l, j F Y') }}</dd></div>
        <div><dt class="text-sm text-slate-500">Jumlah peserta</dt><dd class="font-bold">{{ $application->participant_count }} orang</dd></div>
        <div><dt class="text-sm text-slate-500">Penanggung jawab</dt><dd class="font-bold">{{ $application->pic_name }}, {{ $application->phone }}</dd></div>
        @if ($application->notes)
            <div class="sm:col-span-2"><dt class="text-sm text-slate-500">Catatan Anda</dt><dd>{{ $application->notes }}</dd></div>
        @endif
    </dl>

    @if ($application->status === 'pending')
        <p class="mt-6 rounded-2xl bg-sun-soft p-5 text-navy-dark">Pengajuan Anda sedang ditinjau admin. Anda akan bisa membayar setelah disetujui.</p>
    @elseif ($application->status === 'rejected')
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-5">
            <p class="font-bold text-red-800">Pengajuan ditolak</p>
            <p class="mt-1 text-slate-700">{{ $application->admin_note }}</p>
            <a href="{{ route('customer.applications.create', ['paket' => $application->school_package_id]) }}" class="mt-3 inline-block font-bold text-navy underline underline-offset-2">Buat pengajuan baru</a>
        </div>
    @elseif ($application->order)
        <div class="mt-6 rounded-2xl border border-leaf/30 bg-leaf-soft p-5">
            <p class="font-bold text-leaf">Pengajuan disetujui</p>
            @if ($application->admin_note) <p class="mt-1 text-slate-700">{{ $application->admin_note }}</p> @endif
            <p class="mt-2">Total pembayaran: <span class="font-display text-xl font-semibold text-navy">@rupiah($application->order->total_amount)</span></p>
            <a href="{{ route('customer.orders.show', $application->order) }}" class="mt-3 inline-block rounded-xl bg-navy px-6 py-3 font-display text-lg font-semibold text-white">
                {{ $application->order->isPending() ? 'Bayar sekarang' : 'Lihat pesanan' }}
            </a>
        </div>
    @endif
</div>
@endsection
