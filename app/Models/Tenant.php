<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Tenant as BaseTenant;

#[Fillable(['name', 'domain', 'database'])]
class Tenant extends BaseTenant
{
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
     * The tenant's portal URL, using the current request's scheme and port (e.g. http://tenant1.localhost:8085).
     */
    public function url(string $path = '/'): string
    {
        $request = request();
        $port = in_array($request->getPort(), [80, 443], true) ? '' : ':'.$request->getPort();

        return $request->getScheme().'://'.$this->domain.$port.'/'.ltrim($path, '/');
    }
}
