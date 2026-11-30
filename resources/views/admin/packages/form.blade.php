@extends('layouts.dashboard')

@section('title', ($package->exists ? 'Ubah' : 'Tambah').' paket - Admin')

@section('content')
<div class="max-w-2xl">
    <h1 class="font-display text-3xl font-semibold text-navy">{{ $package->exists ? 'Ubah paket wisata' : 'Tambah paket wisata' }}</h1>

    <form method="POST" novalidate class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6"
          action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
        @csrf
        @if ($package->exists) @method('PUT') @endif

        <x-field name="name" label="Nama paket" :value="$package->name" required />
        <x-field name="description" label="Deskripsi" type="textarea" :value="$package->description" />
        <x-field name="price_per_person" label="Harga per peserta (Rp)" type="number" min="0" step="1000" :value="$package->price_per_person" required />
        <x-field name="min_participants" label="Minimal peserta" type="number" min="1" :value="$package->min_participants" required />
        <x-field name="facilities" label="Fasilitas" type="textarea" :value="$package->facilities" hint="Tulis satu fasilitas per baris." />

        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-navy focus:ring-navy"
                   @checked(old('is_active', $package->is_active))>
            Tampilkan di katalog (aktif)
        </label>

        <div class="flex gap-3">
            <button class="rounded-xl bg-navy px-6 py-2.5 font-bold text-white hover:bg-navy-dark">Simpan</button>
            <a href="{{ route('admin.packages.index') }}" class="rounded-xl border border-slate-300 px-6 py-2.5 font-bold text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
