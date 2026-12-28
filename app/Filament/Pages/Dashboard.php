<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = null;

    public function getTitle(): string|Htmlable
    {
        return __('navigation.dashboard');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
