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
            'admin.only' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
