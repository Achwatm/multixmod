<?php

use App\Models\Tenant;
use Illuminate\Support\Facades\Route;
use Spatie\Multitenancy\Http\Middleware\EnsureValidTenantSession;
use Spatie\Multitenancy\Http\Middleware\NeedsTenant;

// Main domain: platform landing page and the staff area.
Route::domain(config('fortify.domain'))->group(function () {
    Route::get('/', function () {
        return view('staff.welcome');
    })->name('home');

    Route::group(['prefix' => 'admin', 'middleware' => 'auth:staff'], function () {
        Route::get('/', function () {
            return view('staff.dashboard');
        })->name('admin.dashboard');

        Route::get('/security', function () {
            return view('staff.security');
        })->name('admin.security')->middleware('password.confirm');
    });
});

Route::middleware([NeedsTenant::class, EnsureValidTenantSession::class])->group(function () {
    Route::get('/', function () {
        return view('tenant.welcome', ['tenant' => Tenant::current()]);
    })->name('tenant.home');
});
