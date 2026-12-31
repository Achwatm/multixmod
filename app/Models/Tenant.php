<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Tenant as BaseTenant;

#[Fillable(['name', 'domain', 'database', 'theme_id', 'layout_id'])]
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

    public function layoutView(): string
    {
        foreach ([$this->layout, Layout::default()] as $layout) {
            if ($layout?->is_active && $layout->viewExists()) {
                return $layout->view;
            }
        }

        return Layout::FALLBACK_VIEW;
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
     * The tenant's portal URL, using the current request's scheme and port (e.g. http://tenant1.localhost:8085).
     */
    public function url(string $path = '/'): string
    {
        $request = request();
        $port = in_array($request->getPort(), [80, 443], true) ? '' : ':'.$request->getPort();

        return $request->getScheme().'://'.$this->domain.$port.'/'.ltrim($path, '/');
    }
}
