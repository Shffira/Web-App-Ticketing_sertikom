@extends('layouts.dashboard')

@section('title', 'Katalog - The Nice Park Rumpin')

@section('content')
<div class="max-w-5xl">
    <h1 class="font-display text-3xl font-semibold text-navy">Katalog tiket dan paket</h1>

    <form method="POST" action="{{ route('customer.orders.store') }}" novalidate class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf
        <h2 class="font-display text-xl font-semibold text-navy">Beli tiket umum</h2>

        <div class="mt-4 max-w-xs">
            <x-field name="visit_date" label="Tanggal kunjungan" type="date" :value="now()->addDay()->toDateString()" :min="today()->toDateString()" required />
        </div>

        <ul class="mt-5 divide-y divide-slate-100">
            @forelse ($tickets as $t)
                <li class="flex flex-wrap items-center justify-between gap-4 py-4">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('customer.catalog.ticket', $t) }}" class="font-display text-lg font-semibold text-navy underline-offset-2 hover:underline">{{ $t->name }}</a>
                        <p class="text-sm text-slate-600">{{ $t->description }}</p>
                        <p class="mt-1 font-bold text-leaf">@rupiah($t->price)</p>
                    </div>
                    <div>
                        <label for="qty-{{ $t->id }}" class="block text-sm font-bold text-slate-700">Jumlah</label>
                        <input id="qty-{{ $t->id }}" type="number" min="0" max="50" name="quantities[{{ $t->id }}]"
                               value="{{ old('quantities.'.$t->id, 0) }}" data-price="{{ $t->price }}"
                               class="qty mt-1 w-24 rounded-xl border border-slate-300 bg-white px-3 py-2">
                    </div>
                </li>
            @empty
                <li class="py-6 text-center text-slate-500">Belum ada tiket yang tersedia.</li>
            @endforelse
        </ul>

        @error('quantities') <p class="mt-2 text-sm font-semibold text-red-700" role="alert">{{ $message }}</p> @enderror

        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
            <p class="text-slate-600">Perkiraan total: <span id="estimate" class="font-display text-2xl font-semibold text-navy">Rp 0</span>
                <span class="block text-xs">Total resmi dihitung ulang oleh server saat pesanan dibuat.</span></p>
            <button class="rounded-xl bg-navy px-6 py-3 font-display text-lg font-semibold text-white hover:bg-navy-dark">Pesan tiket</button>
        </div>
    </form>

    <section class="mt-8" aria-labelledby="pkg">
        <h2 id="pkg" class="font-display text-xl font-semibold text-navy">Paket kunjungan sekolah</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            @forelse ($packages as $p)
                <article class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="font-display text-lg font-semibold text-leaf">{{ $p->name }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($p->description, 110) }}</p>
                    <p class="mt-2 font-bold">@rupiah($p->price_per_person) <span class="text-sm font-normal text-slate-500">per peserta, minimal {{ $p->min_participants }} peserta</span></p>
                    <div class="mt-4 flex gap-3">
                        <a href="{{ route('customer.catalog.package', $p) }}" class="rounded-xl border border-slate-300 px-4 py-2 font-bold text-navy">Detail</a>
                        <a href="{{ route('customer.applications.create', ['paket' => $p->id]) }}" class="rounded-xl bg-leaf px-4 py-2 font-bold text-white">Ajukan</a>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 sm:col-span-2">Belum ada paket sekolah yang tersedia.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const inputs = document.querySelectorAll('.qty');
    const update = () => {
        let total = 0;
        inputs.forEach(i => total += (parseInt(i.value, 10) || 0) * parseInt(i.dataset.price, 10));
        document.getElementById('estimate').textContent = 'Rp ' + total.toLocaleString('id-ID');
    };
    inputs.forEach(i => i.addEventListener('input', update));
    update();
</script>
@endpush
