<?php
return Illuminate\Foundation\Application::configure(basePath: dirname(__DIR__))
 ->withRouting(web: __DIR__.'/../routes/web.php')
 ->withMiddleware(function (Illuminate\Foundation\Configuration\Middleware $middleware) {$middleware->trimStrings(except: ['sandi','lama','baru']);})
 ->withExceptions(function (Illuminate\Foundation\Configuration\Exceptions $exceptions) {})
 ->create();
