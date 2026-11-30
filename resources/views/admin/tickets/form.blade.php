@extends('layouts.dashboard')

@section('title', ($ticket->exists ? 'Ubah' : 'Tambah').' tiket - Admin')

@section('content')
<div class="max-w-2xl">
    <h1 class="font-display text-3xl font-semibold text-navy">{{ $ticket->exists ? 'Ubah tiket' : 'Tambah tiket' }}</h1>

    <form method="POST" novalidate class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6"
          action="{{ $ticket->exists ? route('admin.tickets.update', $ticket) : route('admin.tickets.store') }}">
        @csrf
        @if ($ticket->exists) @method('PUT') @endif

        <x-field name="name" label="Nama tiket" :value="$ticket->name" required />
        <x-field name="description" label="Deskripsi" type="textarea" :value="$ticket->description" />
        <x-field name="price" label="Harga (Rp)" type="number" min="0" step="1000" :value="$ticket->price" required />
        <x-field name="daily_quota" label="Kuota harian" type="number" min="1" :value="$ticket->daily_quota"
                 hint="Kosongkan jika tidak dibatasi." />

        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-navy focus:ring-navy"
                   @checked(old('is_active', $ticket->is_active))>
            Tampilkan di katalog (aktif)
        </label>

        <div class="flex gap-3">
            <button class="rounded-xl bg-navy px-6 py-2.5 font-bold text-white hover:bg-navy-dark">Simpan</button>
            <a href="{{ route('admin.tickets.index') }}" class="rounded-xl border border-slate-300 px-6 py-2.5 font-bold text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
