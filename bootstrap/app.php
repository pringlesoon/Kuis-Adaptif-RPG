<?php

use App\Http\Middleware\PastikanKarakter;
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
        // Aplikasi ini menamai rute masuk 'masuk', bukan 'login' (bawaan
        // Laravel). Tanpa baris ini, tamu yang membuka rute auth akan
        // mendapat HTTP 500 "Route [login] not defined".
        $middleware->redirectGuestsTo(fn () => route('masuk'));
        $middleware->alias(['karakter' => PastikanKarakter::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
