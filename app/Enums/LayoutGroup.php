<?php

namespace App\Enums;

enum LayoutGroup: string
{
    case Sidebar = 'sidebar';
    case Topbar = 'topbar';

    public function label(): string
    {
        return match ($this) {
            self::Sidebar => 'Sidebar',
            self::Topbar => 'Top bar',
        };
    }
}
