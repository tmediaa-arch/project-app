<?php

use App\Http\Middleware\BlockGuests;
use App\Http\Middleware\EnsurePlanFeature;
use App\Http\Middleware\EnsureTokenMatchesTenant;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // نام‌مستعارهای middleware.
        $middleware->alias([
            'tenant.token' => EnsureTokenMatchesTenant::class,
            'not-guest' => BlockGuests::class,
            'plan.feature' => EnsurePlanFeature::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // همهٔ خطاهای مسیرهای API با پوششِ استانداردِ JSON پاسخ داده می‌شوند:
        //   { "success": false, "message": "...", "errors": {...} }
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return match (true) {
                $e instanceof ValidationException => response()->json([
                    'success' => false,
                    'message' => 'دادهٔ ارسالی نامعتبر است.',
                    'errors' => $e->errors(),
                ], 422),
                $e instanceof AuthenticationException => response()->json([
                    'success' => false,
                    'message' => 'برای این درخواست باید احراز هویت شوید.',
                ], 401),
                $e instanceof AuthorizationException => response()->json([
                    'success' => false,
                    'message' => 'برای این اقدام دسترسی ندارید.',
                ], 403),
                $e instanceof ModelNotFoundException, $e instanceof NotFoundHttpException => response()->json([
                    'success' => false,
                    'message' => 'موردِ درخواستی یافت نشد.',
                ], 404),
                $e instanceof HttpExceptionInterface => response()->json([
                    'success' => false,
                    'message' => $e->getMessage() ?: 'خطا در پردازشِ درخواست.',
                ], $e->getStatusCode()),
                default => response()->json([
                    'success' => false,
                    'message' => config('app.debug') ? $e->getMessage() : 'خطای داخلیِ سرور.',
                ], 500),
            };
        });
    })->create();
