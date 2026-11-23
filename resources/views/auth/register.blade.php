@extends('layouts.base')

@section('title', 'Daftar - The Nice Park Rumpin')

@section('body')
<main class="min-h-screen grid lg:grid-cols-2">

    <section class="relative hidden lg:flex flex-col items-center justify-center bg-sun-soft overflow-hidden px-12">
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-sun/60"></div>
        <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin" class="relative w-72 xl:w-80">
        <p class="relative mt-6 max-w-sm text-center text-lg text-navy-dark font-semibold">
            Buat akun untuk membeli tiket, mengajukan paket sekolah, dan menyimpan e-ticket Anda.
        </p>
        <svg class="absolute bottom-0 inset-x-0 w-full" viewBox="0 0 800 160" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 110 L120 40 L230 105 L360 30 L500 112 L640 50 L800 115 V160 H0Z" fill="#2E6B3A" opacity=".9"/>
            <path d="M0 140 Q200 100 400 135 T800 130 V160 H0Z" fill="#1F4F2A"/>
        </svg>
    </section>

    <section class="flex items-center justify-center bg-cream px-6 py-12">
        <div class="w-full max-w-md">
            <img src="{{ asset('images/logo.png') }}" alt="Logo The Nice Park Rumpin" class="lg:hidden mx-auto h-28 mb-6">

            <h1 class="font-display text-3xl font-semibold text-navy">Daftar sebagai pelanggan</h1>
            <p class="mt-2 text-slate-600">Isi data berikut. Akun Anda langsung aktif setelah mendaftar.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                @php
                    $field = 'mt-1 w-full rounded-xl border bg-white px-4 py-3 focus:border-navy focus:ring-0';
                @endphp

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                           class="{{ $field }} {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('name') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                           class="{{ $field }} {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }}"
                           placeholder="nama@email.com">
                    @error('email') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           aria-describedby="pwHint"
                           aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                           class="{{ $field }} {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }}">
                    <p id="pwHint" class="mt-1 text-sm text-slate-500">Minimal 8 karakter, berisi huruf dan angka.</p>
                    @error('password') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700">Ulangi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="{{ $field }} border-slate-300">
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-navy px-4 py-3 font-display text-lg font-semibold text-white hover:bg-navy-dark transition-colors">
                    Buat akun
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-navy underline underline-offset-2">Masuk</a>
            </p>
        </div>
    </section>
</main>
@endsection