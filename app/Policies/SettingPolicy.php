<?php

namespace App\Policies;

use App\Models\User;

class SettingPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole('Super Admin') && $user->can('settings');
    }
}
