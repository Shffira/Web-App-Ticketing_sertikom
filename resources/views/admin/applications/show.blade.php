@extends('layouts.dashboard')

@section('title', 'Tinjau pengajuan - Admin')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.applications.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Kembali ke daftar</a>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">{{ $application->school_name }}</h1>
        <x-badge :label="$application->statusLabel()" :tone="$application->statusTone()" />
    </div>

    <dl class="mt-6 grid gap-x-6 gap-y-4 rounded-2xl border border-slate-200 bg-white p-6 sm:grid-cols-2">
        <div><dt class="text-sm text-slate-500">Paket</dt><dd class="font-bold">{{ $application->schoolPackage->name }}</dd></div>
        <div><dt class="text-sm text-slate-500">Tanggal kunjungan</dt><dd class="font-bold">{{ $application->visit_date->translatedFormat('l, j F Y') }}</dd></div>
        <div><dt class="text-sm text-slate-500">Jumlah peserta</dt><dd class="font-bold">{{ $application->participant_count }} orang</dd></div>
        <div><dt class="text-sm text-slate-500">Perkiraan total</dt><dd class="font-bold">@rupiah($application->schoolPackage->price_per_person * $application->participant_count)</dd></div>
        <div><dt class="text-sm text-slate-500">Penanggung jawab</dt><dd class="font-bold">{{ $application->pic_name }}</dd></div>
        <div><dt class="text-sm text-slate-500">Telepon</dt><dd class="font-bold">{{ $application->phone }}</dd></div>
        <div><dt class="text-sm text-slate-500">Akun pemohon</dt><dd class="font-bold">{{ $application->user->name }} ({{ $application->user->email }})</dd></div>
        <div><dt class="text-sm text-slate-500">Diajukan</dt><dd class="font-bold">{{ $application->created_at->translatedFormat('j M Y, H:i') }}</dd></div>
        @if ($application->notes)
            <div class="sm:col-span-2"><dt class="text-sm text-slate-500">Catatan pemohon</dt><dd>{{ $application->notes }}</dd></div>
        @endif
    </dl>

    @if ($application->status === 'pending')
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <form method="POST" action="{{ route('admin.applications.approve', $application) }}" class="space-y-4 rounded-2xl border border-leaf/30 bg-leaf-soft p-6">
                @csrf
                <h2 class="font-display text-xl font-semibold text-leaf">Setujui</h2>
                <p class="text-sm text-slate-700">Pesanan akan dibuat otomatis dan pelanggan bisa langsung membayar.</p>
                <x-field name="approve_note" label="Catatan untuk pelanggan (opsional)" type="textarea" rows="2" />
                <button class="rounded-xl bg-leaf px-6 py-2.5 font-bold text-white">Setujui pengajuan</button>
            </form>

            <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="space-y-4 rounded-2xl border border-red-200 bg-red-50 p-6">
                @csrf
                <h2 class="font-display text-xl font-semibold text-red-800">Tolak</h2>
                <p class="text-sm text-slate-700">Alasan penolakan wajib diisi dan akan terlihat oleh pelanggan.</p>
                <x-field name="admin_note" label="Alasan penolakan" type="textarea" rows="2" />
                <button class="rounded-xl bg-red-700 px-6 py-2.5 font-bold text-white">Tolak pengajuan</button>
            </form>
        </div>
    @else
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <p class="text-sm text-slate-500">Ditinjau oleh {{ $application->reviewer?->name ?? '-' }} pada {{ $application->reviewed_at?->translatedFormat('j M Y, H:i') ?? '-' }}</p>
            @if ($application->admin_note)
                <p class="mt-2"><span class="font-bold">Catatan:</span> {{ $application->admin_note }}</p>
            @endif
            @if ($application->order)
                <a href="{{ route('admin.orders.show', $application->order) }}" class="mt-3 inline-block font-bold text-navy underline underline-offset-2">Lihat pesanan {{ $application->order->order_code }}</a>
            @endif
        </div>
    @endif
</div>
@endsection
