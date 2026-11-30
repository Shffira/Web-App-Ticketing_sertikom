@extends('layouts.dashboard')

@section('title', $package->name.' - The Nice Park Rumpin')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('customer.catalog.index') }}" class="text-sm font-bold text-navy underline underline-offset-2">Kembali ke katalog</a>
    <h1 class="mt-2 font-display text-3xl font-semibold text-navy">{{ $package->name }}</h1>
    <p class="mt-1 font-display text-2xl font-semibold text-leaf">@rupiah($package->price_per_person) <span class="text-base font-normal text-slate-500">per peserta</span></p>
    <p class="mt-4 text-slate-700">{{ $package->description }}</p>

    <dl class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
        <dt class="text-sm text-slate-500">Minimal peserta</dt>
        <dd class="font-bold">{{ $package->min_participants }} orang</dd>
        @if ($package->facilities)
            <dt class="mt-4 text-sm text-slate-500">Fasilitas</dt>
            <dd>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    @foreach (preg_split('/\r\n|\r|\n/', trim($package->facilities)) as $line)
                        @if (trim($line) !== '') <li>{{ $line }}</li> @endif
                    @endforeach
                </ul>
            </dd>
        @endif
    </dl>

    <a href="{{ route('customer.applications.create', ['paket' => $package->id]) }}" class="mt-6 inline-block rounded-xl bg-leaf px-6 py-3 font-display text-lg font-semibold text-white">Ajukan paket ini</a>
    <p class="mt-2 text-sm text-slate-500">Admin akan meninjau pengajuan Anda sebelum Anda diminta membayar.</p>
</div>
@endsection
