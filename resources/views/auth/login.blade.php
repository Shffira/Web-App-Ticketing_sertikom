@extends('layouts.base')

@section('title', 'Masuk - The Nice Park Rumpin')

@push('head')
<link rel="stylesheet" href="{{ asset('css/glass.css') }}">
@endpush

@section('body')
<div class="park-bg park-bg--putih" aria-hidden="true"></div>

<main class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-6 py-10 lg:grid-cols-[1.1fr_0.9fr]">

    <section>
        <img src="{{ asset('images/logo-transparent.png') }}" alt="Logo The Nice Park Rumpin" class="h-40 w-40 drop-shadow-lg sm:h-52 sm:w-52">
        <h1 class="mt-6 font-display text-4xl font-semibold leading-tight text-navy sm:text-5xl">Selamat datang di<br>The Nice Park Rumpin</h1>
        <p class="mt-4 max-w-md text-lg text-slate-600">Beli tiket, ajukan paket sekolah, dan pantau pesanan dalam satu tempat.</p>
    </section>

    <section class="glass glass-strong w-full max-w-md justify-self-center rounded-3xl p-8 lg:justify-self-end">
        <h2 class="font-display text-3xl font-semibold text-navy">Masuk ke akun Anda</h2>
        <p class="mt-2 text-slate-600">Admin dan pelanggan masuk lewat halaman yang sama.</p>

        @if ($errors->any())
            <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50/90 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       class="glass-input mt-1 w-full rounded-xl px-4 py-3 focus:ring-0 @error('email') border-red-400! @enderror"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700">Kata sandi</label>
                <div class="relative mt-1">
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="glass-input w-full rounded-xl px-4 py-3 pr-28 focus:ring-0">
                    <button type="button" id="togglePw" class="absolute inset-y-0 right-3 text-sm font-bold text-navy">Tampilkan</button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy focus:ring-navy">
                Ingat saya di perangkat ini
            </label>

            <button type="submit"
                    class="w-full rounded-xl bg-navy px-4 py-3 font-display text-lg font-semibold text-white shadow-lg shadow-navy/30 transition-colors hover:bg-navy-dark">
                Masuk
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-700">
            Belum punya akun?
            <a href="{{ Route::has('register') ? route('register') : '#' }}" class="font-bold text-navy underline underline-offset-2">Daftar sebagai pelanggan</a>
        </p>
    </section>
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
