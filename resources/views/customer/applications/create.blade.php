@extends('layouts.dashboard')

@section('title', 'Ajukan paket sekolah - The Nice Park Rumpin')

@section('content')
<div class="max-w-2xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Ajukan paket sekolah</h1>
    <p class="text-slate-600">Admin akan meninjau pengajuan ini. Anda baru membayar setelah disetujui.</p>

    <form method="POST" action="{{ route('customer.applications.store') }}" novalidate class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf

        <div>
            <label for="school_package_id" class="block text-sm font-bold text-slate-700">Paket wisata</label>
            <select id="school_package_id" name="school_package_id" required
                    class="mt-1 w-full rounded-xl border bg-white px-4 py-3 {{ $errors->has('school_package_id') ? 'border-red-400' : 'border-slate-300' }}">
                <option value="">Pilih paket</option>
                @foreach ($packages as $p)
                    <option value="{{ $p->id }}" @selected((int) old('school_package_id', $selected) === $p->id)>
                        {{ $p->name }} - Rp {{ number_format($p->price_per_person, 0, ',', '.') }} per peserta (min. {{ $p->min_participants }})
                    </option>
                @endforeach
            </select>
            @error('school_package_id') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
        </div>

        <x-field name="school_name" label="Nama sekolah" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="pic_name" label="Nama penanggung jawab" required />
            <x-field name="phone" label="Nomor telepon" type="tel" placeholder="081234567890" required />
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="visit_date" label="Tanggal kunjungan" type="date" :min="now()->addDay()->toDateString()" required />
            <x-field name="participant_count" label="Jumlah peserta" type="number" min="1" required />
        </div>
        <x-field name="notes" label="Catatan (opsional)" type="textarea" rows="3" />

        <button class="rounded-xl bg-leaf px-6 py-3 font-display text-lg font-semibold text-white">Kirim pengajuan</button>
    </form>
</div>
@endsection
