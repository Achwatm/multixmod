<?php

namespace App\Enums;

enum LayoutGroup: string
{
    case Sidebar = 'sidebar';
    case Topbar = 'topbar';
    case Split = 'split';
    case Single = 'single';

    public function label(): string
    {
        return match ($this) {
            self::Sidebar => 'Sidebar',
            self::Topbar => 'Top bar',
            self::Split => 'Split screen',
            self::Single => 'Single column',
        };
    }
}
