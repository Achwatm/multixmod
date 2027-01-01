<?php

namespace App\Models;

use App\Enums\LayoutGroup;
use App\Enums\LayoutType;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\View;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class Layout extends Model
{
    use UsesLandlordConnection;

    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => LayoutType::class,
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

    /**
     * @param  Builder<Layout>  $query
     */
    #[Scope]
    protected function ofType(Builder $query, LayoutType $type): void
    {
        $query->where('type', $type);
    }

    public static function default(LayoutType $type = LayoutType::App): ?self
    {
        return static::query()->ofType($type)->active()->first();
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
