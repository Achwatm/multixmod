<?php

use App\Enums\CustomFieldSet;
use App\Enums\LayoutType;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\TenantCustomFieldController;
use App\Http\Controllers\Admin\TenantModuleController;
use App\Http\Controllers\Admin\TenantStaffController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Tenant\CartController;
use App\Http\Controllers\Tenant\ClientController;
use App\Http\Controllers\Tenant\InboxController;
use App\Http\Controllers\Tenant\InvoiceController;
use App\Http\Controllers\Tenant\InvoiceSettingsController;
use App\Http\Controllers\Tenant\MessageController;
use App\Http\Controllers\Tenant\OrderController;
use App\Http\Controllers\Tenant\ProductCategoryController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\TicketCategoryController;
use App\Http\Controllers\Tenant\TicketController;
use App\Http\Controllers\Tenant\UserController;
use App\Http\Controllers\TenantIconController;
use App\Http\Controllers\UpdateThemeController;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Models\Layout;
use App\Models\Module;
use App\Models\Tenant;
use App\Models\Theme;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Spatie\Multitenancy\Http\Middleware\EnsureValidTenantSession;
use Spatie\Multitenancy\Http\Middleware\NeedsTenant;

// Fortify's routes file reads its guard from config while it is loaded, so it is loaded once per guard.
$fortifyRoutes = function (string $guard) {
    $original = config('fortify.guard');
    config(['fortify.guard' => $guard]);

    require base_path('vendor/laravel/fortify/routes/routes.php');

    config(['fortify.guard' => $original]);
};

// Tenant icons, on the main domain and on tenant domains.
// Icons are public images: no session, cookies or CSRF, so serving one doesn't touch the database.
Route::get('/tenant-icons/{tenant}/{file}', TenantIconController::class)
    ->where(['tenant' => '[0-9]+', 'file' => 'icon-[a-f0-9]{12}\.svg'])
    ->withoutMiddleware([EncryptCookies::class, AddQueuedCookiesToResponse::class, StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class, EnsureAccountIsActive::class])
    ->name('tenant-icon');

// Main domain: platform landing page and the staff area.
Route::domain(config('fortify.domain'))->group(function () use ($fortifyRoutes) {
    Route::get('/', function () {
        return view('staff.welcome', [
            'tenants' => Tenant::query()->with(['theme', 'modules'])->orderBy('id')->limit(4)->get(),
            'modules' => Module::query()->orderBy('name')->get(),
            'themes' => Theme::query()->orderBy('name')->limit(6)->get(),
            'layouts' => Layout::query()->ofType(LayoutType::App)->where('is_active', true)->orderBy('id')->get(),
            'themeCount' => Theme::count(),
            'layoutCount' => Layout::query()->ofType(LayoutType::App)->count(),
            'authLayouts' => Layout::query()->ofType(LayoutType::Auth)->active()->get(),
        ]);
    })->name('home');

    Route::prefix('admin')->group(function () use ($fortifyRoutes) {
        $fortifyRoutes('staff');

        Route::middleware('auth:staff')->group(function () {
            Route::get('/', function () {
                return view('staff.dashboard');
            })->name('admin.dashboard');

            Route::get('/security', function () {
                return view('staff.security');
            })->name('admin.security')->middleware('password.confirm');

            Route::put('/theme', UpdateThemeController::class)->name('admin.theme');

            Route::resource('tenants', TenantController::class)->only(['index', 'show', 'edit', 'update'])->names('admin.tenants');
            Route::get('/tenants/{tenant}/staff/search', [TenantStaffController::class, 'search'])->name('admin.tenants.staff.search');
            Route::post('/tenants/{tenant}/staff', [TenantStaffController::class, 'store'])->name('admin.tenants.staff.store');
            Route::delete('/tenants/{tenant}/staff/{staff}', [TenantStaffController::class, 'destroy'])->name('admin.tenants.staff.destroy');
            Route::get('/tenants/{tenant}/modules', [TenantModuleController::class, 'index'])->name('admin.tenants.modules.index');
            Route::put('/tenants/{tenant}/modules/{module}', [TenantModuleController::class, 'store'])->name('admin.tenants.modules.store');
            Route::delete('/tenants/{tenant}/modules/{module}', [TenantModuleController::class, 'destroy'])->name('admin.tenants.modules.destroy');
            Route::controller(TenantCustomFieldController::class)->prefix('/tenants/{tenant}/{fieldSet}')->name('admin.tenants.fields.')
                ->whereIn('fieldSet', array_column(CustomFieldSet::cases(), 'value'))->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{field}/edit', 'edit')->name('edit');
                    Route::put('/{field}', 'update')->name('update');
                    Route::delete('/{field}', 'destroy')->name('destroy');
                });
            Route::resource('modules', ModuleController::class)->only(['index', 'show', 'edit', 'update'])->names('admin.modules');
            Route::resource('themes', ThemeController::class)->names('admin.themes');
            Route::resource('staff', StaffController::class)->except('destroy')->names('admin.staff');
            Route::patch('/staff/{staff}/status', [StaffController::class, 'toggleStatus'])->name('admin.staff.status');
        });
    });
});

// Tenant domains. Registered after the main domain routes, so these only match other hosts.
Route::middleware([NeedsTenant::class, EnsureValidTenantSession::class])->name('tenant.')->group(function () use ($fortifyRoutes) {
    // Without the Landing page module the domain opens the portal itself.
    Route::get('/', function () {
        $tenant = Tenant::current();

        if (! $tenant->hasLandingPage()) {
            return redirect()->route(auth('web')->check() ? 'tenant.dashboard' : 'tenant.login');
        }

        return view('tenant.welcome', ['tenant' => $tenant]);
    })->name('home');

    $fortifyRoutes('web');

    Route::middleware('auth:web')->group(function () {
        Route::get('/dashboard', function () {
            return view('tenant.dashboard', ['tenant' => Tenant::current()]);
        })->name('dashboard');

        Route::get('/profile', function () {
            return view('tenant.profile', ['tenant' => Tenant::current()]);
        })->name('profile')->middleware('password.confirm:tenant.password.confirm');

        Route::put('/theme', UpdateThemeController::class)->name('theme');

        Route::resource('users', UserController::class)->except('destroy');
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');

        Route::resource('clients', ClientController::class)->except('destroy');
        Route::patch('/clients/{client}/status', [ClientController::class, 'toggleStatus'])->name('clients.status');

        // Registered before the products resource, so "categories" isn't read as a product slug.
        Route::resource('products/categories', ProductCategoryController::class)->except('show')->names('products.categories');
        Route::resource('products', ProductController::class);

        // Registered before the tickets resource, so "categories" isn't read as a ticket number.
        Route::resource('tickets/categories', TicketCategoryController::class)->except('show')->names('tickets.categories');
        Route::resource('tickets', TicketController::class);

        Route::controller(CartController::class)->prefix('cart')->name('cart')->group(function () {
            Route::get('/', 'show');
            Route::post('/items', 'add')->name('.add');
            Route::patch('/items/{item}', 'updateItem')->name('.items.update');
            Route::delete('/items/{item}', 'removeItem')->name('.items.destroy');
            Route::get('/checkout', 'checkout')->name('.checkout');
            Route::post('/checkout', 'place')->name('.place');
        });
        Route::resource('orders', OrderController::class)->except(['create', 'store']);

        Route::get('/invoices/settings', [InvoiceSettingsController::class, 'edit'])->name('invoices.settings');
        Route::put('/invoices/settings', [InvoiceSettingsController::class, 'update'])->name('invoices.settings.update');
        Route::controller(InvoiceController::class)->group(function () {
            Route::get('/invoices/clients', 'searchClients')->name('invoices.clients');
            Route::get('/invoices/products', 'searchProducts')->name('invoices.products');
            Route::post('/invoices/{invoice}/issue', 'issue')->whereNumber('invoice')->name('invoices.issue');
            Route::post('/invoices/{invoice}/paid', 'markPaid')->whereNumber('invoice')->name('invoices.paid');
            Route::post('/invoices/{invoice}/unpaid', 'markUnpaid')->whereNumber('invoice')->name('invoices.unpaid');
            Route::post('/invoices/{invoice}/cancel', 'cancel')->whereNumber('invoice')->name('invoices.cancel');
            Route::get('/invoices/{invoice}/pdf', 'pdf')->whereNumber('invoice')->name('invoices.pdf');
        });
        Route::resource('invoices', InvoiceController::class)->where(['invoice' => '[0-9]+']);

        Route::controller(InboxController::class)->prefix('messages/inbox')->name('messages.inbox')->group(function () {
            Route::get('/', 'index');
            Route::post('/read', 'markAllRead')->name('.read');
            Route::get('/{message}', 'show')->whereNumber('message')->name('.show');
            Route::patch('/{message}', 'update')->whereNumber('message')->name('.update');
        });
        Route::controller(MessageController::class)->prefix('messages')->name('messages')->group(function () {
            Route::get('/', 'index');
            Route::get('/new', 'create')->name('.create');
            Route::get('/related', 'searchRelated')->name('.related');
            Route::post('/', 'store')->name('.store');
            Route::post('/groups', 'storeGroup')->name('.groups.store');
            Route::get('/{conversation}', 'show')->whereNumber('conversation')->name('.show');
            Route::post('/{conversation}', 'send')->whereNumber('conversation')->name('.send');
            Route::patch('/{conversation}', 'update')->whereNumber('conversation')->name('.update');
            Route::delete('/{conversation}/members/{member}', 'removeMember')->whereNumber(['conversation', 'member'])->name('.members.destroy');
        });
    });
});
