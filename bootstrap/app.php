<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'throttle.form' => \App\Http\Middleware\ThrottleFormSubmit::class,
            'sanitize' => \App\Http\Middleware\SanitizeInput::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle 404 Not Found
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data yang Anda cari tidak ditemukan.',
                ], 404);
            }

            return response()->view('errors.404', [
                'message' => 'Halaman tidak ditemukan.',
            ], 404);
        });

        // Handle 403 Forbidden (Unauthorized)
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk melakukan aksi ini.',
                ], 403);
            }

            return back()->with('error', 'Anda tidak memiliki akses untuk melakukan aksi ini.');
        });

        // Log all exceptions in production
        $exceptions->reportable(function (\Throwable $e) {
            if (app()->environment('production')) {
                \Illuminate\Support\Facades\Log::error('Exception: ' . $e->getMessage(), [
                    'exception' => $e,
                    'url' => request()->fullUrl(),
                    'user_id' => auth()->id(),
                ]);
            }
        });
    })->create();

