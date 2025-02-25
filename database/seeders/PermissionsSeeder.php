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

        Permission::firstOrCreate(['name' => 'task.hasError', 'section' => 'Задачи']);
        Permission::firstOrCreate(['name' => 'task.useTimer', 'section' => 'Задачи']);
        Permission::firstOrCreate(['name' => 'broker.read', 'section' => 'Интеграции']);
        Permission::firstOrCreate(['name' => 'analytic.read', 'section' => 'Аналитика']);
        Permission::firstOrCreate(['name' => 'user.read', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'user.write', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'user.auth', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'role.read', 'section' => 'Роли и привилегии']);
        Permission::firstOrCreate(['name' => 'role.write', 'section' => 'Роли и привилегии']);
        Permission::firstOrCreate(['name' => 'directory.read', 'section' => 'Справочники']);
        Permission::firstOrCreate(['name' => 'directory.write', 'section' => 'Справочники']);
        Permission::firstOrCreate(['name' => 'setting', 'section' => 'Настройки']);
        Permission::firstOrCreate(['name' => 'history', 'section' => 'Логи']);

        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo(Permission::all());
    }
}
