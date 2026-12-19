<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Hello, World!';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
