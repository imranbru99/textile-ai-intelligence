<?php

namespace App\Providers;

use App\Modules\Foundation\Models\Factory;
use App\Modules\Foundation\Models\Setting;
use App\Policies\FactoryPolicy;
use App\Policies\SettingPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Setting::class, SettingPolicy::class);
        Gate::policy(Factory::class, FactoryPolicy::class);
        Gate::define('module', function ($user, string $module) {
            return (Setting::modules()[$module] ?? false) && ($user->hasRole('Super Admin') || $user->getAllPermissions()->contains(fn ($permission) => str_starts_with($permission->name, $module.'.')));
        });
        Event::listen(Login::class, fn (Login $event) => activity()->causedBy($event->user)->log('login'));
    }
}
