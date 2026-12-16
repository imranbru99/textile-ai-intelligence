<?php

namespace App\Modules\Foundation\Filament;

use Filament\Pages\Page;

class Audit extends Page
{
    protected string $view = 'audit';

    public static function getNavigationLabel(): string
    {
        return __('ui.audit');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('audit') ?? false;
    }
}
