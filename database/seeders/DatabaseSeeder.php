<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Foundation\Models\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $factory = Factory::withoutGlobalScopes()->firstOrCreate(['name' => 'Indigo Shuttle Works']);
        $roles = config('textile.roles');
        $all = array_unique(array_merge(...array_values($roles)));
        foreach ($all as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        foreach ($roles as $name => $permissions) {
            Role::findOrCreate($name, 'web')->syncPermissions($name === 'Super Admin' ? $all : $permissions);
            $user = User::firstOrCreate(['demo_role' => $name], ['email' => Str::slug($name).'@example.test', 'name' => $name, 'factory_id' => $factory->id, 'password' => config('textile.password') ?: Str::random(40)]);
            $user->syncRoles([$name]);
        }
    }
}
