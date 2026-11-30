@extends('layouts.dashboard')

@section('title', 'Pengajuan sekolah - Admin')

@section('content')
<div class="max-w-6xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Pengajuan paket sekolah</h1>

    <nav class="mt-4 flex flex-wrap gap-2" aria-label="Filter status">
        @php $filters = ['' => 'Semua'] + \App\Models\SchoolApplication::LABELS; @endphp
        @foreach ($filters as $key => $label)
            <a href="{{ route('admin.applications.index', $key !== '' ? ['status' => $key] : []) }}"
               class="rounded-full px-4 py-1.5 text-sm font-bold {{ (string) $status === (string) $key ? 'bg-navy text-white' : 'border border-slate-300 bg-white text-navy' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>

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
                    <td class="py-3 pr-3 font-bold">{{ $a->school_name }}<span class="block font-normal text-slate-500">{{ $a->pic_name }}, {{ $a->phone }}</span></td>
                    <td class="py-3 pr-3">{{ $a->schoolPackage->name }}</td>
                    <td class="py-3 pr-3">{{ $a->visit_date->translatedFormat('j M Y') }}</td>
                    <td class="py-3 pr-3">{{ $a->participant_count }}</td>
                    <td class="py-3 pr-3"><x-badge :label="$a->statusLabel()" :tone="$a->statusTone()" /></td>
                    <td class="py-3"><a href="{{ route('admin.applications.show', $a) }}" class="font-bold text-navy underline underline-offset-2">Tinjau</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-slate-500">Tidak ada pengajuan pada filter ini.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
