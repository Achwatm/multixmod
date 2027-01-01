<?php

namespace App\Models;

use App\Enums\LayoutType;
use App\Modules\LandingPage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Spatie\Multitenancy\Models\Tenant as BaseTenant;

#[Fillable(['name', 'domain', 'database', 'theme_id', 'layout_id', 'auth_layout_id'])]
class Tenant extends BaseTenant
{
    /**
     * The portal's color theme. Without one the tenant uses the default colors.
     *
     * @return BelongsTo<Theme, $this>
     */
    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /**
     * @return BelongsTo<Layout, $this>
     */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(Layout::class);
    }

    /**
     * The layout of the log-in and password pages.
     *
     * @return BelongsTo<Layout, $this>
     */
    public function authLayout(): BelongsTo
    {
        return $this->belongsTo(Layout::class, 'auth_layout_id');
    }

    public function layoutView(): string
    {
        return $this->resolveLayoutView($this->layout, LayoutType::App);
    }

    public function authLayoutView(): string
    {
        return $this->resolveLayoutView($this->authLayout, LayoutType::Auth);
    }

    private function resolveLayoutView(?Layout $layout, LayoutType $type): string
    {
        foreach ([$layout, Layout::default($type)] as $candidate) {
            if ($candidate?->is_active && $candidate->type === $type && $candidate->viewExists()) {
                return $candidate->view;
            }
        }

        return $type->fallbackView();
    }

    /**
     * Staff members assigned to this tenant. Admins can access it without being assigned.
     *
     * @return BelongsToMany<Staff, $this>
     */
    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(Staff::class)->withTimestamps();
    }

    /**
     * Modules switched on for this tenant.
     *
     * @return BelongsToMany<Module, $this>
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class)->withTimestamps();
    }

    /**
     * @param  class-string  $model
     */
    public function hasModule(string $model): bool
    {
        return $this->modules->contains('model', $model);
    }

    /**
     * Modules that add a section to the portal. The landing page is the portal's front door, not a section.
     *
     * @return Collection<int, Module>
     */
    public function sectionModules(): Collection
    {
        return $this->modules->reject(fn (Module $module) => $module->model === LandingPage::class)->sortBy('name')->values();
    }

    /**
     * Where the tenant's SVG icon is served, on whichever domain is showing it; null without an icon.
     */
    public function iconUrl(): ?string
    {
        return $this->icon_path ? route('tenant-icon', [$this->id, basename($this->icon_path)]) : null;
    }

    public function hasLandingPage(): bool
    {
        return $this->hasModule(LandingPage::class);
    }

    /**
     * The tenant's portal URL, using the current request's scheme and port (e.g. http://tenant1.localhost:8085).
     */
    public function url(string $path = '/'): string
    {
        $request = request();
        $port = in_array($request->getPort(), [80, 443], true) ? '' : ':'.$request->getPort();

        return $request->getScheme().'://'.$this->domain.$port.'/'.ltrim($path, '/');
    }
}
