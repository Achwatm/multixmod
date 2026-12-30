<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Models\Tenant;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Exceptions\NoCurrentTenant;
use Spatie\Multitenancy\Http\Middleware\EnsureValidTenantSession;
use Spatie\Multitenancy\Http\Middleware\NeedsTenant;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->web(append: EnsureAccountIsActive::class);

        // Staff use the main domain, tenant users their tenant's domain.
        $middleware->redirectGuestsTo(fn () => Tenant::checkCurrent() ? route('tenant.login') : route('login'));
        $middleware->redirectUsersTo(fn () => Tenant::checkCurrent() ? route('tenant.dashboard') : route('admin.dashboard'));

        // Check the tenant before authenticating: otherwise "auth:web" looks up the user on an unknown
        // host (no tenant database) or with another tenant's session.
        $middleware->prependToPriorityList(before: AuthenticatesRequests::class, prepend: EnsureValidTenantSession::class);
        $middleware->prependToPriorityList(before: EnsureValidTenantSession::class, prepend: NeedsTenant::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // A host that is neither the main domain nor a known tenant domain.
        $exceptions->map(NoCurrentTenant::class, fn (NoCurrentTenant $e) => new NotFoundHttpException(previous: $e));

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
