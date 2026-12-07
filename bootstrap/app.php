<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /*
         * Preferensi admin (bahasa/tema/zona waktu) dan idle timeout dipasang
         * pada group rute admin yang sudah login.
         */
        $middleware->alias([
            'admin.prefs' => \App\Http\Middleware\ApplyAdminPreferences::class,
            'admin.idle' => \App\Http\Middleware\EnforceAdminIdleTimeout::class,
        ]);

        /*
         * Rute login admin bernama "admin.login", bukan "login" bawaan Laravel.
         * Tanpa ini, middleware auth akan memanggil route('login') yang tidak
         * ada dan tamu yang membuka /admin/dashboard mendapat error 500
         * alih-alih diarahkan ke halaman login.
         *
         * Hanya argvumen guests yang diisi: redirectTo() memakai argumen
         * positional, jadi menulis redirectTo('/') malah menimpa tujuan tamu.
         */
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
