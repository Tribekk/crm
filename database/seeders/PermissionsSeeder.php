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

        $permissions = [
            ['data' => ['name' => 'deal.read', 'section' => 'Сделки'], 'hasAdmin' => true],
            ['data' => ['name' => 'deal.write', 'section' => 'Сделки'], 'hasAdmin' => true],
            ['data' => ['name' => 'deal.accessOnlyMyTask', 'section' => 'Сделки']],
            ['data' => ['name' => 'deal.commission.budget.write', 'section' => 'Сделки']],
            ['data' => ['name' => 'company.read', 'section' => 'Компании'], 'hasAdmin' => true],
            ['data' => ['name' => 'company.write', 'section' => 'Компании'], 'hasAdmin' => true],
            ['data' => ['name' => 'company.contact.read', 'section' => 'Компании'], 'hasAdmin' => true],
            ['data' => ['name' => 'agent.read', 'section' => 'Мои агенты'], 'hasAdmin' => true],
            ['data' => ['name' => 'agent.accessOnlyMy', 'section' => 'Мои агенты']],
            ['data' => ['name' => 'agent.accessOnlyDepartment', 'section' => 'Мои агенты']],
            ['data' => ['name' => 'agent.write', 'section' => 'Мои агенты'], 'hasAdmin' => true],
            ['data' => ['name' => 'agent.write.users', 'section' => 'Мои агенты'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.read', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.write', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.hasError', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.isUrgency', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.useTimer', 'section' => 'Задачи']],
            ['data' => ['name' => 'task.useLimitPause', 'section' => 'Задачи']],
            ['data' => ['name' => 'task.useAutoPause', 'section' => 'Задачи']],
            ['data' => ['name' => 'task.accessOnlyMy', 'section' => 'Задачи']],
            ['data' => ['name' => 'task.estimate.write', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.estimate.writeEver', 'section' => 'Задачи']],
            ['data' => ['name' => 'task.responsible.write', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'task.responsible.writeEver', 'section' => 'Задачи'], 'hasAdmin' => true],
            ['data' => ['name' => 'document.read', 'section' => 'Документы'], 'hasAdmin' => true],
            ['data' => ['name' => 'personnel.vacations.read', 'section' => 'Сотрудники'], 'hasAdmin' => true],
            ['data' => ['name' => 'personnel.vacations.write', 'section' => 'Сотрудники'], 'hasAdmin' => true],
            ['data' => ['name' => 'personnel.timesheet.read', 'section' => 'Сотрудники'], 'hasAdmin' => true],
            ['data' => ['name' => 'personnel.timesheet.write', 'section' => 'Сотрудники'], 'hasAdmin' => true],
            ['data' => ['name' => 'broker.read', 'section' => 'Интеграции'], 'hasAdmin' => true],
            ['data' => ['name' => 'analytic.read', 'section' => 'Аналитика'], 'hasAdmin' => true],
            ['data' => ['name' => 'analytic.financial.read', 'section' => 'Аналитика'], 'hasAdmin' => true],
            ['data' => ['name' => 'user.read', 'section' => 'Пользователи'], 'hasAdmin' => true],
            ['data' => ['name' => 'user.write', 'section' => 'Пользователи'], 'hasAdmin' => true],
            ['data' => ['name' => 'user.auth', 'section' => 'Пользователи'], 'hasAdmin' => true],
            ['data' => ['name' => 'role.read', 'section' => 'Роли и привилегии'], 'hasAdmin' => true],
            ['data' => ['name' => 'role.write', 'section' => 'Роли и привилегии'], 'hasAdmin' => true],
            ['data' => ['name' => 'directory.read', 'section' => 'Справочники'], 'hasAdmin' => true],
            ['data' => ['name' => 'directory.write', 'section' => 'Справочники'], 'hasAdmin' => true],
            ['data' => ['name' => 'setting', 'section' => 'Настройки'], 'hasAdmin' => true],
            ['data' => ['name' => 'history', 'section' => 'Логи'], 'hasAdmin' => true],
            ['data' => ['name' => 'desktop.read', 'section' => 'Рабочий стол'], 'hasAdmin' => true],
            ['data' => ['name' => 'search-engine', 'section' => 'Глобальный поиск'], 'hasAdmin' => true],
            ['data' => ['name' => 'disk', 'section' => 'Файловое хранилище'], 'hasAdmin' => true],
        ];

        $adminPermissions = [];
        foreach ($permissions as $permission) {
            $createdPermission = Permission::firstOrCreate($permission['data']);
            if ($createdPermission && ($permission['hasAdmin'] ?? false)) {
                $adminPermissions[] = $createdPermission;
            }
        }

        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo($adminPermissions);
    }
}
