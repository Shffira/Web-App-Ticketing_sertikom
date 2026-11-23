@extends('layouts.base')

@section('title', 'Masuk - The Nice Park Rumpin')

@section('body')
<main class="min-h-screen grid lg:grid-cols-2">

    {{-- Sisi kiri: logo + suasana taman --}}
    <section class="relative hidden lg:flex flex-col items-center justify-center bg-sun-soft overflow-hidden px-12">
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-sun/60"></div>
        <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin" class="relative w-80 xl:w-96 drop-shadow-sm">
        <p class="relative mt-6 max-w-sm text-center text-lg text-navy-dark font-semibold">
            Beli tiket, ajukan paket sekolah, dan pantau pesanan dalam satu tempat.
        </p>
        <svg class="absolute bottom-0 inset-x-0 w-full" viewBox="0 0 800 160" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 110 L120 40 L230 105 L360 30 L500 112 L640 50 L800 115 V160 H0Z" fill="#2E6B3A" opacity=".9"/>
            <path d="M0 140 Q200 100 400 135 T800 130 V160 H0Z" fill="#1F4F2A"/>
        </svg>
    </section>

    {{-- Sisi kanan: form --}}
    <section class="flex items-center justify-center bg-cream px-6 py-12">
        <div class="w-full max-w-md">
            <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin" class="lg:hidden mx-auto h-32 mb-6">

            <h1 class="font-display text-3xl font-semibold text-navy">Masuk ke akun Anda</h1>
            <p class="mt-2 text-slate-600">Admin dan pelanggan masuk lewat halaman yang sama.</p>

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:border-navy focus:ring-0 @error('email') border-red-400 @enderror"
                           placeholder="nama@email.com">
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
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy focus:ring-navy">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit"
                        class="w-full rounded-xl bg-navy px-4 py-3 font-display text-lg font-semibold text-white hover:bg-navy-dark transition-colors">
                    Masuk
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ Route::has('register') ? route('register') : '#' }}" class="font-bold text-navy underline underline-offset-2">Daftar sebagai pelanggan</a>
            </p>
        </div>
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
