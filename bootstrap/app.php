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
        // Only the APP_URL host and its subdomains are accepted, so canonical and sitemap
        // links cannot follow a forged Host header. Not enforced in local or testing.
        $middleware->trustHosts();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })
    // env() returns nothing inside withMiddleware because .env is not loaded yet, so the
    // trusted proxy list is read here, after boot. Skipped when cached: config:cache boots
    // the app and bakes the value in.
    ->booted(function (Application $app): void {
        if (! $app->configurationIsCached()) {
            config(['trustedproxy.proxies' => env('TRUSTED_PROXIES') ?: null]);
        }
    })->create();
