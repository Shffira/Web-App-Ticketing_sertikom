@extends('layouts.base')

@section('title', 'Masuk - The Nice Park Rumpin')

@section('body')
{{-- Letakkan foto taman di public/images/login-bg.jpg. Jika belum ada, ilustrasi bawaan dipakai. --}}
@php $hasPhoto = file_exists(public_path('images/login-bg.jpg')); @endphp

<main class="relative min-h-screen overflow-hidden bg-navy-dark">

    @if ($hasPhoto)
        <img src="{{ asset('images/login-bg.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
    @else
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs><linearGradient id="sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7EC8F2"/><stop offset="1" stop-color="#FFF3C4"/></linearGradient></defs>
            <rect width="1200" height="700" fill="url(#sky)"/>
            <circle cx="900" cy="170" r="70" fill="#FFC20E"/>
            <path d="M0 470 L200 300 L360 450 L560 280 L760 460 L960 320 L1200 470 V700 H0Z" fill="#3F8A4C"/>
            <g transform="translate(930 350)" stroke="#E8E9F8" stroke-width="5" fill="none">
                <circle r="150"/><circle r="8" fill="#E8E9F8"/>
                <path d="M0-150V150M-150 0H150M-106-106L106 106M106-106L-106 106"/>
                <g fill="#FFC20E" stroke="none"><circle cy="-150" r="14"/><circle cx="150" r="14"/><circle cy="150" r="14"/><circle cx="-150" r="14"/></g>
            </g>
            <path d="M0 560 Q300 500 600 560 T1200 540 V700 H0Z" fill="#2E6B3A"/>
            <path d="M0 640 Q300 600 600 645 T1200 630 V700 H0Z" fill="#1F4F2A"/>
        </svg>
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/90 via-navy-dark/55 to-navy-dark/10"></div>

    <div class="relative mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-6 py-10 lg:grid-cols-[1.1fr_0.9fr]">

        {{-- Judul dengan logo --}}
        <section class="text-white">
            <div class="flex items-center gap-4 sm:gap-5">
                <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin"
                     class="h-24 w-24 shrink-0 rounded-2xl bg-white/95 p-1.5 shadow-lg sm:h-32 sm:w-32">
                <h1 class="font-display text-3xl font-semibold leading-tight sm:text-5xl">
                    Selamat datang di<br>The Nice Park Rumpin
                </h1>
            </div>
            <p class="mt-6 max-w-lg text-lg text-white/90">Nikmati keseruan wisata bersama keluarga, sekolah, dan teman-teman.</p>
            <ul class="mt-5 space-y-2 font-semibold">
                @foreach (['Beli tiket dengan mudah', 'Pesan paket kunjungan sekolah', 'Dapatkan e-ticket setelah pembayaran'] as $item)
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-leaf">
                            <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" stroke="white" stroke-width="3" aria-hidden="true"><path d="M4 10l4 4 8-8"/></svg>
                        </span>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Kartu login --}}
        <section class="w-full max-w-md justify-self-center rounded-3xl bg-white/95 p-8 shadow-2xl backdrop-blur lg:justify-self-end">
            <h2 class="font-display text-2xl font-semibold text-navy">Login akun</h2>
            <p class="mt-1 text-sm text-slate-600">Akses akun Anda untuk melanjutkan.</p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:border-navy focus:ring-0" placeholder="nama@email.com">
                </div>
                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700">Kata sandi</label>
                    <div class="relative mt-1">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-28 focus:border-navy focus:ring-0">
                        <button type="button" id="togglePw" class="absolute inset-y-0 right-3 text-sm font-bold text-navy">Tampilkan</button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy focus:ring-navy"> Ingat saya
                </label>
                <button type="submit" class="w-full rounded-xl bg-navy px-4 py-3 font-display text-lg font-semibold text-white transition-colors hover:bg-navy-dark">Masuk</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ Route::has('register') ? route('register') : '#' }}" class="font-bold text-navy underline underline-offset-2">Daftar sekarang</a>
            </p>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
    const pw = document.getElementById('password'), btn = document.getElementById('togglePw');
    btn.addEventListener('click', () => {
        const show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    });
</script>
@endpush
