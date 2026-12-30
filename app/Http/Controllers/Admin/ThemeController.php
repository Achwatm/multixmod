<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DestroyThemeRequest;
use App\Http\Requests\Admin\ThemeRequest;
use App\Models\Layout;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function index(): View|RedirectResponse
    {
        Gate::authorize('viewAny', Theme::class);

        $themes = Theme::query()->withCount('tenants')->orderBy('name')->paginate(12)->withQueryString();

        if ($themes->isEmpty() && $themes->currentPage() > 1) {
            return redirect($themes->url($themes->lastPage()));
        }

        return view('staff.themes.index', ['themes' => $themes]);
    }

    public function create(): View
    {
        Gate::authorize('create', Theme::class);

        return view('staff.themes.create', [
            'theme' => new Theme,
            'layout' => Layout::default(),
        ]);
    }

    public function store(ThemeRequest $request): RedirectResponse
    {
        $theme = Theme::create($request->validated());

        return redirect()->route('admin.themes.show', $theme)->with('status', 'theme-created');
    }

    public function show(Request $request, Theme $theme): View
    {
        Gate::authorize('view', $theme);

        return view('staff.themes.show', [
            'theme' => $theme,
            'layout' => Layout::default(),
            'tenants' => $request->user('staff')->accessibleTenants()->whereBelongsTo($theme)->with('layout')->orderBy('name')->get(),
            'usageCount' => $theme->tenants()->count(),
        ]);
    }

    public function edit(Theme $theme): View
    {
        Gate::authorize('update', $theme);

        return view('staff.themes.edit', [
            'theme' => $theme,
            'layout' => Layout::default(),
        ]);
    }

    public function update(ThemeRequest $request, Theme $theme): RedirectResponse
    {
        $theme->update($request->validated());

        return redirect()->route('admin.themes.show', $theme)->with('status', 'theme-updated');
    }

    public function destroy(DestroyThemeRequest $request, Theme $theme): RedirectResponse
    {
        $theme->delete();

        return redirect()->route('admin.themes.index')->with('status', 'theme-deleted');
    }
}
