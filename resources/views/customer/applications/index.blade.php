@extends('layouts.dashboard')

@section('title', 'Pengajuan sekolah - The Nice Park Rumpin')

@section('content')
<div class="max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">Pengajuan paket sekolah</h1>
        <a href="{{ route('customer.applications.create') }}" class="rounded-xl bg-leaf px-5 py-2.5 font-bold text-white">Buat pengajuan</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr>
                <th class="py-2 pr-3 font-semibold">Sekolah</th>
                <th class="py-2 pr-3 font-semibold">Paket</th>
                <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                <th class="py-2 pr-3 font-semibold">Peserta</th>
                <th class="py-2 pr-3 font-semibold">Status</th>
                <th class="py-2 font-semibold"><span class="sr-only">Tindakan</span></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($applications as $a)
                <tr>
                    <td class="py-3 pr-3 font-bold">{{ $a->school_name }}</td>
                    <td class="py-3 pr-3">{{ $a->schoolPackage->name }}</td>
                    <td class="py-3 pr-3">{{ $a->visit_date->translatedFormat('j M Y') }}</td>
                    <td class="py-3 pr-3">{{ $a->participant_count }}</td>
                    <td class="py-3 pr-3"><x-badge :label="$a->statusLabel()" :tone="$a->statusTone()" /></td>
                    <td class="py-3 whitespace-nowrap">
                        <a href="{{ route('customer.applications.show', $a) }}" class="font-bold text-navy underline underline-offset-2">Detail</a>
                        @if ($a->order?->isPending())
                            <a href="{{ route('customer.orders.show', $a->order) }}" class="ml-3 font-bold text-leaf underline underline-offset-2">Bayar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-500">Anda belum mengajukan paket sekolah.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
