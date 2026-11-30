<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Pengguna yang sudah login dan membuka halaman tamu (login/daftar)
        // dikirim ke dashboard sesuai perannya, bukan kembali ke "/" (penyebab redirect berulang).
        $middleware->redirectUsersTo(fn (Request $request) =>
            $request->user()?->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard')
        );

        // Notifikasi server-ke-server dari Midtrans tidak membawa token CSRF.
        // Keamanannya dijaga lewat verifikasi signature + cek status ke server Midtrans.
        $middleware->validateCsrfTokens(except: ['midtrans/notification']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
