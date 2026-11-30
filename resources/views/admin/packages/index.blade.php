@extends('layouts.dashboard')

@section('title', 'Paket wisata - Admin')

@section('content')
<div class="max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">Paket wisata sekolah</h1>
        <a href="{{ route('admin.packages.create') }}" class="rounded-xl bg-navy px-5 py-2.5 font-bold text-white hover:bg-navy-dark">Tambah paket</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
        <table class="w-full text-left text-sm">
            <thead class="text-slate-500"><tr>
                <th class="py-2 pr-3 font-semibold">Nama</th>
                <th class="py-2 pr-3 font-semibold">Harga per peserta</th>
                <th class="py-2 pr-3 font-semibold">Minimal peserta</th>
                <th class="py-2 pr-3 font-semibold">Status</th>
                <th class="py-2 font-semibold">Tindakan</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($packages as $p)
                <tr>
                    <td class="py-3 pr-3 font-bold">{{ $p->name }}</td>
                    <td class="py-3 pr-3">@rupiah($p->price_per_person)</td>
                    <td class="py-3 pr-3">{{ $p->min_participants }}</td>
                    <td class="py-3 pr-3"><x-badge :label="$p->is_active ? 'Aktif' : 'Nonaktif'" :tone="$p->is_active ? 'leaf' : 'red'" /></td>
                    <td class="py-3 whitespace-nowrap">
                        <a href="{{ route('admin.packages.edit', $p) }}" class="font-bold text-navy underline underline-offset-2">Ubah</a>
                        <form method="POST" action="{{ route('admin.packages.destroy', $p) }}" class="ml-3 inline" onsubmit="return confirm('Hapus paket {{ e($p->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-700 underline underline-offset-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-500">Belum ada paket. Klik "Tambah paket" untuk memulai.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $packages->links() }}</div>
    </div>
</div>
@endsection
