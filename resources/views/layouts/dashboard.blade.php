@extends('layouts.base')

@php
    $isAdmin = auth()->user()->role === 'admin';

    $nav = $isAdmin ? [
        ['Ringkasan',         route('admin.dashboard'),            'admin.dashboard'],
        ['Tiket umum',        route('admin.tickets.index'),        'admin.tickets.*'],
        ['Paket wisata',      route('admin.packages.index'),       'admin.packages.*'],
        ['Pengajuan sekolah', route('admin.applications.index'),   'admin.applications.*'],
        ['Pesanan',           route('admin.orders.index'),         'admin.orders.*'],
        ['Pembayaran',        route('admin.payments.index'),       'admin.payments.*'],
    ] : [
        ['Beranda',           route('customer.dashboard'),            'customer.dashboard'],
        ['Katalog dan beli tiket', route('customer.catalog.index'),   'customer.catalog.*'],
        ['Pengajuan sekolah', route('customer.applications.index'),   'customer.applications.*'],
        ['Riwayat pesanan',   route('customer.orders.index'),         'customer.orders.*'],
        ['E-ticket saya',     route('customer.etickets.index'),       'customer.etickets.*'],
    ];
@endphp

@push('head')
<link rel="stylesheet" href="{{ asset('css/glass.css') }}">
@endpush

@section('body')
<div class="park-bg" aria-hidden="true"></div>
<div class="min-h-screen lg:flex">

    <header class="lg:hidden print:hidden flex items-center justify-between glass-dark px-4 py-3 text-white">
        <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Rumpin" class="h-12 rounded-lg bg-white/95 p-1">
        <button id="menuBtn" aria-controls="sidebar" aria-expanded="false" class="rounded-lg px-3 py-2 font-bold hover:bg-white/10">Menu</button>
    </header>

    <aside id="sidebar" class="hidden lg:flex print:hidden w-full lg:w-64 shrink-0 flex-col glass-dark text-white lg:sticky lg:top-0 lg:h-screen">
        <div class="hidden lg:block px-5 pt-6 pb-4">
            <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Rumpin" class="mx-auto h-28 rounded-2xl bg-white/95 p-2">
            <p class="mt-3 text-center text-sm text-white/80">{{ $isAdmin ? 'Panel admin' : 'Akun pelanggan' }}</p>
        </div>

        <nav class="flex-1 px-3 py-2 space-y-1" aria-label="Menu utama">
            @foreach ($nav as [$label, $href, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ $href }}" @if($active) aria-current="page" @endif
                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 font-semibold transition-colors
                          {{ $active ? 'bg-sun text-navy-dark' : 'text-white/85 hover:bg-white/10' }}">
                    <span class="h-2 w-2 shrink-0 rounded-full {{ $active ? 'bg-navy-dark' : 'bg-white/40' }}"></span>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/15 px-5 py-4">
            <p class="font-bold truncate">{{ auth()->user()->name }}</p>
            <p class="text-sm text-white/70 truncate">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="w-full rounded-xl border border-white/30 px-4 py-2 font-semibold hover:bg-white/10">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0 px-5 py-8 lg:px-10 lg:py-10">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
@endsection

@push('scripts')
<script>
    const menuBtn = document.getElementById('menuBtn'), sidebar = document.getElementById('sidebar');
    menuBtn?.addEventListener('click', () => {
        const open = sidebar.classList.toggle('hidden') === false;
        menuBtn.setAttribute('aria-expanded', open);
    });
</script>
@endpush
