
@extends('layouts.base')

@section('title', 'Daftar - The Nice Park Rumpin')

@push('head')
<link rel="stylesheet" href="{{ asset('css/glass.css') }}">
@endpush

@section('body')
<div class="park-bg park-bg--putih" aria-hidden="true"></div>

<main class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-6 py-10 lg:grid-cols-[1.1fr_0.9fr]">

    {{-- Bagian kiri --}}
    <section>
        <img src="{{ asset('images/logo-transparent.png') }}"
             alt="Logo The Nice Park Rumpin"
             class="h-40 w-40 drop-shadow-lg sm:h-52 sm:w-52">

        <h1 class="mt-6 font-display text-4xl font-semibold leading-tight text-navy sm:text-5xl">
            Selamat datang di<br>The Nice Park Rumpin
        </h1>

        <p class="mt-4 max-w-md text-lg text-slate-600">
            Beli tiket, ajukan paket sekolah, dan pantau pesanan dalam satu tempat.
        </p>
    </section>

    {{-- Bagian kanan --}}
    <section class="glass glass-strong w-full max-w-md justify-self-center rounded-3xl p-8 lg:justify-self-end">

        <h2 class="font-display text-3xl font-semibold text-navy">
            Buat akun pelanggan
        </h2>

        <p class="mt-2 text-slate-600">
            Daftarkan akun Anda untuk mulai menikmati layanan The Nice Park Rumpin.
        </p>

        {{-- Error --}}
        @if ($errors->any())
            <div role="alert"
                 class="mt-6 rounded-xl border border-red-200 bg-red-50/90 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-bold text-slate-700">
                    Nama lengkap
                </label>

                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name') }}"
                       required
                       autofocus
                       autocomplete="name"
                       class="glass-input mt-1 w-full rounded-xl px-4 py-3 focus:ring-0 @error('name') border-red-400! @enderror"
                       placeholder="Nama lengkap Anda">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700">
                    Email
                </label>

                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       class="glass-input mt-1 w-full rounded-xl px-4 py-3 focus:ring-0 @error('email') border-red-400! @enderror"
                       placeholder="nama@email.com">
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-bold text-slate-700">
                    Kata sandi
                </label>

                <div class="relative mt-1">
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="new-password"
                           class="glass-input w-full rounded-xl px-4 py-3 pr-28 focus:ring-0"
                           placeholder="Minimal 8 karakter">

                    <button type="button"
                            id="togglePw"
                            class="absolute inset-y-0 right-3 text-sm font-bold text-navy">
                        Tampilkan
                    </button>
                </div>
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-slate-700">
                    Konfirmasi kata sandi
                </label>

                <div class="relative mt-1">
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           autocomplete="new-password"
                           class="glass-input w-full rounded-xl px-4 py-3 pr-28 focus:ring-0"
                           placeholder="Ulangi kata sandi">

                    <button type="button"
                            id="toggleConfirmPw"
                            class="absolute inset-y-0 right-3 text-sm font-bold text-navy">
                        Tampilkan
                    </button>
                </div>
            </div>

            {{-- Tombol daftar --}}
            <button type="submit"
                    class="w-full rounded-xl bg-navy px-4 py-3 font-display text-lg font-semibold text-white shadow-lg shadow-navy/30 transition-colors hover:bg-navy-dark">
                Daftar
            </button>
        </form>

        {{-- Link Login --}}
        <p class="mt-8 text-center text-sm text-slate-700">
            Sudah punya akun?
            <a href="{{ route('login') }}"
               class="font-bold text-navy underline underline-offset-2">
                Masuk
            </a>
        </p>
    </section>
</main>
@endsection

@push('scripts')
<script>
    const password = document.getElementById('password');
    const togglePw = document.getElementById('togglePw');

    togglePw.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        togglePw.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    });

    const confirmPassword = document.getElementById('password_confirmation');
    const toggleConfirmPw = document.getElementById('toggleConfirmPw');

    toggleConfirmPw.addEventListener('click', () => {
        const show = confirmPassword.type === 'password';
        confirmPassword.type = show ? 'text' : 'password';
        toggleConfirmPw.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    });
</script>
@endpush
