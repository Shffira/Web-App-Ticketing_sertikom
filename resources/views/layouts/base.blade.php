<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'The Nice Park Rumpin')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind via CDN agar langsung jalan tanpa npm. Untuk produksi, pindahkan ke Vite. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    navy:  { DEFAULT: '#1A1F8C', dark: '#12166B', soft: '#E8E9F8' },
                    sun:   { DEFAULT: '#FFC20E', soft: '#FFF3C4' },
                    leaf:  { DEFAULT: '#2E6B3A', soft: '#E3F0E5' },
                    cream: '#FFFBEF',
                },
                fontFamily: {
                    display: ['Fredoka', 'ui-rounded', 'sans-serif'],
                    sans: ['Nunito', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
            } },
        }
    </script>
    <style>
        :focus-visible { outline: 3px solid #1A1F8C; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
    </style>
    @stack('head')
</head>
<body class="font-sans text-slate-800 antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>
