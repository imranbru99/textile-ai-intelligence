<?php

namespace App\Modules\Foundation\Filament;

use App\Modules\Foundation\Models\Setting;
use Filament\Pages\Page;

class Settings extends Page
{
    protected string $view = 'settings';

    public static function getNavigationLabel(): string
    {
        return __('ui.settings');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage', Setting::class) ?? false;
    }

    public function toggle(string $key): void
    {
        abort_unless(static::canAccess(), 403);
        abort_unless(array_key_exists($key, config('modules')), 404);
        \DB::transaction(function () use ($key) {
            $enabled = ! Setting::modules()[$key];
            Setting::updateOrCreate(['key' => $key], compact('enabled'));
            activity()->causedBy(auth()->user())->withProperties(compact('key', 'enabled'))->log('toggle');
        });
    }
}
