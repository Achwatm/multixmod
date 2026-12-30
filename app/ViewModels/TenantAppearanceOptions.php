<?php

namespace App\ViewModels;

use App\Models\Layout;
use App\Models\Theme;
use Illuminate\Support\Collection;

class TenantAppearanceOptions
{
    /** @var Collection<int, Theme> */
    public readonly Collection $themes;

    /** @var Collection<int, Layout> */
    public readonly Collection $layouts;

    public function __construct()
    {
        $this->themes = Theme::query()->withCount('tenants')->orderBy('name')->get();
        $this->layouts = Layout::query()->active()->get();
    }

    /**
     * @return Collection<string, Collection<int, Layout>>
     */
    public function layoutGroups(): Collection
    {
        return $this->layouts->groupBy(fn (Layout $layout) => $layout->group->label());
    }

    /**
     * @return Collection<int|string, array<string, mixed>>
     */
    public function previewThemes(): Collection
    {
        return $this->themes
            ->mapWithKeys(fn (Theme $theme) => [$theme->id => Theme::preview($theme)])
            ->prepend(Theme::preview(null), '');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function previewLayouts(): Collection
    {
        return $this->layouts->mapWithKeys(fn (Layout $layout) => [$layout->id => $layout->preview()]);
    }
}
