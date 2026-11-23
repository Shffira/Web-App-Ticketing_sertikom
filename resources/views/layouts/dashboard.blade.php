@extends('layouts.base')

@php
    $isAdmin = auth()->user()->role === 'admin';

    // Ganti '#' dengan route() setelah halaman terkait dibuat.
    $nav = $isAdmin ? [
        ['Ringkasan',            route('admin.dashboard'), 'admin.dashboard'],
        ['Tiket umum',           '#', 'admin.tickets.*'],
        ['Paket wisata',         '#', 'admin.packages.*'],
        ['Pengajuan sekolah',    '#', 'admin.proposals.*'],
        ['Pesanan',              '#', 'admin.orders.*'],
        ['Pembayaran',           '#', 'admin.payments.*'],
    ] : [
        ['Beranda',              route('customer.dashboard'), 'customer.dashboard'],
        ['Beli tiket',           '#', 'customer.catalog.*'],
        ['Ajukan paket sekolah', '#', 'customer.proposals.*'],
        ['Riwayat pesanan',      '#', 'customer.orders.*'],
        ['E-ticket saya',        '#', 'customer.etickets.*'],
    ];
@endphp

@section('body')
<div class="min-h-screen lg:flex bg-cream">

    {{-- Bar atas untuk layar kecil --}}
    <header class="lg:hidden flex items-center justify-between bg-navy px-4 py-3 text-white">
        <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Rumpin" class="h-12 rounded-lg bg-white/95 p-1">
        <button id="menuBtn" aria-controls="sidebar" aria-expanded="false" class="rounded-lg px-3 py-2 font-bold hover:bg-white/10">Menu</button>
    </header>

    {{-- Sidebar --}}
    <aside id="sidebar" class="hidden lg:flex w-full lg:w-64 shrink-0 flex-col bg-navy text-white lg:min-h-screen">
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
                    <span class="h-2 w-2 rounded-full {{ $active ? 'bg-navy-dark' : 'bg-white/40' }}"></span>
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

    {{-- Konten --}}
    <main class="flex-1 min-w-0 px-5 py-8 lg:px-10 lg:py-10">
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
