<?php

namespace App\Http\Controllers;

use App\Enums\ThemeMode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Saves the logged-in staff member's or tenant user's light / dark / system preference.
 */
class UpdateThemeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'theme' => ['required', Rule::enum(ThemeMode::class)],
        ]);

        $user = $request->user();
        $user->theme = ThemeMode::from($validated['theme']);
        $user->save();

        // The theme switch saves in the background; without JavaScript it is a normal form post.
        return $request->expectsJson()
            ? response()->json(['theme' => $user->theme->value])
            : back();
    }
}
