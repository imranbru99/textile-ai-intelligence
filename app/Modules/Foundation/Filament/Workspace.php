<?php

namespace App\Modules\Foundation\Filament;

use Filament\Pages\Dashboard;

class Workspace extends Dashboard
{
    protected string $view = 'workspace';

    public static function getNavigationLabel(): string
    {
        return __('ui.workspace');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }
}
