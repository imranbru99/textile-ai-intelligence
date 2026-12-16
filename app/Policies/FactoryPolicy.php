<?php

namespace App\Policies;

use App\Models\User;
use App\Modules\Foundation\Models\Factory;

class FactoryPolicy
{
    public function view(User $user, Factory $factory): bool
    {
        return $user->hasRole('Super Admin') || $user->factory_id === $factory->id;
    }
}
