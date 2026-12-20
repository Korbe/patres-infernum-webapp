<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Wer zu oft absendet, sieht die Meldung im Formular und behält seine Eingaben.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if (! $request->header('X-Inertia')) {
                return null;
            }

            $field = match (true) {
                $request->routeIs('registration.store') => 'run',
                $request->routeIs('login.store') => 'email',
                $request->routeIs('user-password.update') => 'current_password',
                default => 'password',
            };
            $minutes = max(1, (int) ceil((int) ($e->getHeaders()['Retry-After'] ?? 60) / 60));

            // 303, damit der Browser nach PUT die Seite wieder mit GET lädt.
            return back(303)->withErrors([$field => trans_choice('auth.throttle_minutes', $minutes)]);
        });
    })->create();
