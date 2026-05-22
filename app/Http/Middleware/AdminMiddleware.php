<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}

/*
|--------------------------------------------------------------------------
| REGISTER THIS MIDDLEWARE
|--------------------------------------------------------------------------
| In app/Http/Kernel.php, add to $routeMiddleware array:
|
|   'admin' => \App\Http\Middleware\AdminMiddleware::class,
|
| OR in Laravel 11+ (bootstrap/app.php):
|
|   ->withMiddleware(function (Middleware $middleware) {
|       $middleware->alias(['admin' => \App\Http\Middleware\AdminMiddleware::class]);
|   })
|--------------------------------------------------------------------------
*/