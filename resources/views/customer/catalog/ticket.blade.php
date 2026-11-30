@extends('layouts.dashboard')

@section('title', $ticket->name.' - The Nice Park Rumpin')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('customer.catalog.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Kembali ke katalog</a>
    <h1 class="mt-2 font-display text-3xl font-semibold text-navy">{{ $ticket->name }}</h1>
    <p class="mt-1 font-display text-2xl font-semibold text-leaf">@rupiah($ticket->price)</p>
    <p class="mt-4 text-slate-700">{{ $ticket->description ?: 'Tiket masuk The Nice Park Rumpin.' }}</p>
    @if ($ticket->daily_quota)
        <p class="mt-2 text-sm text-slate-500">Kuota harian: {{ number_format($ticket->daily_quota, 0, ',', '.') }} tiket.</p>
    @endif

    <form method="POST" action="{{ route('customer.orders.store') }}" novalidate class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf
        <x-field name="visit_date" label="Tanggal kunjungan" type="date" :value="now()->addDay()->toDateString()" :min="today()->toDateString()" required />
        <div>
            <label for="qty" class="block text-sm font-bold text-slate-700">Jumlah tiket</label>
            <input id="qty" type="number" min="1" max="50" name="quantities[{{ $ticket->id }}]" value="{{ old('quantities.'.$ticket->id, 1) }}"
                   class="mt-1 w-28 rounded-xl border border-slate-300 bg-white px-4 py-3">
            @error('quantities') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
        </div>
        <button class="rounded-xl bg-navy px-6 py-3 font-display text-lg font-semibold text-white hover:bg-navy-dark">Pesan sekarang</button>
    </form>
</div>
@endsection
