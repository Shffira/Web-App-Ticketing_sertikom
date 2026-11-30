<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('park.name'))</title>
    <meta name="description" content="@yield('description', config('park.description'))">
    <meta property="og:title" content="@yield('title', config('park.name'))">
    <meta property="og:description" content="@yield('description', config('park.description'))">
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
    <a class="skip" href="#main">Lewati ke konten utama</a>
    @yield('body')
</body>
</html>
