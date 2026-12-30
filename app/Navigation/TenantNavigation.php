<?php

namespace App\Navigation;

class TenantNavigation
{
    /**
     * @return list<array<string, mixed>>
     */
    protected static function definition(): array
    {
        return [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'route' => 'tenant.dashboard', 'description' => 'Your overview'],
            ['key' => 'account', 'label' => 'Account', 'icon' => 'user', 'children' => [
                ['key' => 'profile', 'label' => 'Profile', 'icon' => 'user', 'route' => 'tenant.profile', 'description' => 'Name, email and password'],
            ]],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function groups(): array
    {
        return array_map(static::resolve(...), static::definition());
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function links(): array
    {
        $links = [];

        foreach (static::groups() as $item) {
            array_push($links, ...($item['children'] ?: [$item]));
        }

        return $links;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    protected static function resolve(array $item): array
    {
        $children = array_map(static::resolve(...), $item['children'] ?? []);

        return [
            ...$item,
            'url' => isset($item['route']) ? route($item['route']) : null,
            'children' => $children,
            'active' => isset($item['route'])
                ? request()->routeIs($item['route'])
                : in_array(true, array_column($children, 'active'), true),
        ];
    }
}
