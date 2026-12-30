<?php

namespace App\Models;

use App\Enums\LayoutGroup;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\View;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class Layout extends Model
{
    use UsesLandlordConnection;

    public const FALLBACK_VIEW = 'tenant.layouts.nav.classic';

    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'group' => LayoutGroup::class,
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Tenant, $this>
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * @param  Builder<Layout>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public static function default(): ?self
    {
        return static::query()->active()->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function preview(): array
    {
        return [
            'name' => $this->name,
            'group' => $this->group->label(),
            'description' => $this->description,
        ];
    }

    public function viewExists(): bool
    {
        return View::exists($this->view);
    }
}
