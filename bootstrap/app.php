<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Mendaftarkan alias middleware yang digunakan (hanya isGuest dan guru.auth)
        $middleware->alias([
            'isGuest'   => App\Http\Middleware\IsGuest::class,
            'guru.auth' => App\Http\Middleware\GuruAuth::class,
        ]);

        // Hanya route siswa (tanpa login) yang dikecualikan. Route guru tetap wajib token CSRF.
        $middleware->validateCsrfTokens(except: [
            'kuis/cek-token',
            'kuis/*/submit',
            'tugas/kumpulkan',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // kode akses siswa tidak ikut disimpan sebagai "old input" saat validasi gagal
        $exceptions->dontFlash(['kode_akses', 'kode_lama', 'kode_baru', 'kode_baru_confirmation']);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
