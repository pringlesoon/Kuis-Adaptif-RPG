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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'karakter' => PastikanKarakter::class,
        ]);
        // Rute masuk bernama 'masuk', bukan 'login' (bawaan Laravel),
        // jadi tamu yang membuka rute auth harus diarahkan ke /masuk.
        $middleware->redirectGuestsTo(fn () => route('masuk'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
