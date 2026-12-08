<?php

use App\Http\Middleware\UserAkses;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Tambahkan Trusted Proxies agar Laravel mengenali koneksi HTTPS dari Tunnel
        $middleware->trustProxies(at: '*');

        // 2. Alias Middleware lu yang sudah ada
        $middleware->alias([
            'admin' => UserAkses::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();