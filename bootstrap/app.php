<?php

use App\Http\Middleware\CheckScreenAccess;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'screen' => CheckScreenAccess::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
        $middleware->redirectGuestsTo('/Authentication/login');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );

        // Permission na thakle 403 page-er bodole dashboard-e niye SweetAlert dekhabe
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $user = $request->user();

            if ($e->getStatusCode() !== 403 || ! $user || $request->is('api', 'api/*')) {
                return null;
            }

            // Dashboard-er permission na thakle user-er prothom accessible page
            $url = $user->canMenu('Dashboard/dashboard') ? '/Dashboard/dashboard' : $user->homeUrl();

            // Jaoar moto page na thakle (ba same page hole, loop eraate) default 403
            if ($url === null || ($request->isMethod('GET') && '/'.$request->path() === $url)) {
                return null;
            }

            $message = 'You do not have permission.';
            $request->session()->flash('permission_error', $message);

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message, 'redirect' => $url], 403);
            }

            return redirect($url);
        });
    })->create();
