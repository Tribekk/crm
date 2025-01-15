<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::firstOrCreate(['name' => 'user.read', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'user.write', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'user.auth', 'section' => 'Пользователи']);

        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo(Permission::all());
    }
}
