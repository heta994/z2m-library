<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'allow.reviewer.dashboard' => \App\Http\Middleware\AllowReviewerDashboard::class,
            'allow.vendor.dashboard' => \App\Http\Middleware\AllowVendorDashboard::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Page Expired (419) – never show raw 419; always redirect to login with message
        $exceptions->render(function (TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session expired. Please refresh and try again.',
                ], 419);
            }
            return redirect()
                ->guest(url('/login'))
                ->with('error', 'Session expired. Please log in again.');
        });

        // Catch any 419 response (e.g. from framework) and convert to redirect for web
        $exceptions->render(function (HttpException $e, $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session expired. Please refresh and try again.',
                ], 419);
            }
            return redirect()
                ->guest(url('/login'))
                ->with('error', 'Session expired. Please log in again.');
        });

        // Any other error: show well-designed error card page (no stack trace in production)
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->expectsJson()) {
                return null;
            }

            // Handle AuthenticationException (guest hitting auth middleware)
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return redirect()->guest(route('login'))
                    ->with('error', 'Please log in to verify your email address or access your dashboard.');
            }

            $code = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
            if ($code === 419) {
                return null; // already handled above
            }

            if ($code === 403 && $request->is('storage/*')) {
                $requestedStoragePath = preg_replace('#^storage/#', '', $request->path());
                // #region agent log
                @file_put_contents(base_path('debug-6b615c.log'), json_encode([
                    'sessionId' => '6b615c',
                    'runId' => 'initial',
                    'hypothesisId' => 'H1,H2,H3,H4',
                    'location' => 'bootstrap/app.php:exceptions-render',
                    'message' => 'Captured storage 403 for image request',
                    'data' => [
                        'path' => $request->path(),
                        'full_url' => $request->fullUrl(),
                        'route_name' => $request->route()?->getName(),
                        'route_uri' => $request->route()?->uri(),
                        'exception_class' => get_class($e),
                        'exception_message' => $e->getMessage(),
                        'local_disk_serve' => config('filesystems.disks.local.serve'),
                        'local_disk_root' => config('filesystems.disks.local.root'),
                        'public_disk_root' => config('filesystems.disks.public.root'),
                        'private_candidate_exists' => file_exists(storage_path('app/private/' . $requestedStoragePath)),
                        'public_candidate_exists' => file_exists(public_path('storage/' . $requestedStoragePath)),
                        'storage_app_public_candidate_exists' => file_exists(storage_path('app/public/' . $requestedStoragePath)),
                    ],
                    'timestamp' => round(microtime(true) * 1000),
                ], JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
                // #endregion
            }

            $title = $code === 403 ? 'Access denied' : ($code === 404 ? 'Page not found' : 'Something went wrong');
            $message = config('app.debug') ? $e->getMessage() : 'An error occurred. Please try again or contact support.';
            return response()->view('errors.layout', [
                'code' => $code,
                'title' => $title,
                'message' => $message,
            ], $code);
        });
    })->create();
