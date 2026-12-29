<?php

use App\Models\Tenant;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Exceptions\NoCurrentTenant;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        // Staff use the main domain, tenant users their tenant's domain.
        $middleware->redirectGuestsTo(fn () => Tenant::checkCurrent() ? route('tenant.login') : route('login'));
        $middleware->redirectUsersTo(fn () => Tenant::checkCurrent() ? route('tenant.dashboard') : route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // A host that is neither the main domain nor a known tenant domain.
        $exceptions->map(NoCurrentTenant::class, fn (NoCurrentTenant $e) => new NotFoundHttpException(previous: $e));

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
