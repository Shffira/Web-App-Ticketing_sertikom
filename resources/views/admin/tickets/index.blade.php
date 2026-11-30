@extends('layouts.dashboard')

@section('title', 'Tiket umum - Admin')

@section('content')
<div class="max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">Tiket umum</h1>
        <a href="{{ route('admin.tickets.create') }}" class="rounded-xl bg-navy px-5 py-2.5 font-bold text-white hover:bg-navy-dark">Tambah tiket</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr>
                <th class="py-2 pr-3 font-semibold">Nama</th>
                <th class="py-2 pr-3 font-semibold">Harga</th>
                <th class="py-2 pr-3 font-semibold">Kuota harian</th>
                <th class="py-2 pr-3 font-semibold">Status</th>
                <th class="py-2 font-semibold">Tindakan</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($tickets as $t)
                <tr>
                    <td class="py-3 pr-3 font-bold">{{ $t->name }}</td>
                    <td class="py-3 pr-3">@rupiah($t->price)</td>
                    <td class="py-3 pr-3">{{ $t->daily_quota ? number_format($t->daily_quota, 0, ',', '.') : 'Tanpa batas' }}</td>
                    <td class="py-3 pr-3"><x-badge :label="$t->is_active ? 'Aktif' : 'Nonaktif'" :tone="$t->is_active ? 'leaf' : 'red'" /></td>
                    <td class="py-3 whitespace-nowrap">
                        <a href="{{ route('admin.tickets.edit', $t) }}" class="font-bold text-navy underline underline-offset-2">Ubah</a>
                        <form method="POST" action="{{ route('admin.tickets.destroy', $t) }}" class="ml-3 inline" onsubmit="return confirm('Hapus tiket {{ e($t->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-700 underline underline-offset-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-500">Belum ada tiket. Klik "Tambah tiket" untuk memulai.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
</div>
@endsection
