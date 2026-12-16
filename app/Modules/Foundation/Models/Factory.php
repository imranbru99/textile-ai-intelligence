<?php

namespace App\Modules\Foundation\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope('factory', function (Builder $query) {
            $user = auth()->user();
            if (! $user?->hasRole('Super Admin')) {
                $query->whereKey($user?->factory_id);
            }
        });
    }
}
