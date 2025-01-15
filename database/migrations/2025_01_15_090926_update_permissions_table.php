<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Permission::firstOrCreate(['name' => 'broker.read', 'section' => 'Интеграции']);
        Permission::firstOrCreate(['name' => 'analytic.read', 'section' => 'Аналитика']);
        Permission::firstOrCreate(['name' => 'role.read', 'section' => 'Роли и привилегии']);
        Permission::firstOrCreate(['name' => 'role.write', 'section' => 'Роли и привилегии']);
        Permission::firstOrCreate(['name' => 'directory.read', 'section' => 'Справочники']);
        Permission::firstOrCreate(['name' => 'directory.write', 'section' => 'Справочники']);
        Permission::firstOrCreate(['name' => 'setting', 'section' => 'Настройки']);
        Permission::firstOrCreate(['name' => 'history', 'section' => 'Логи']);

        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo(Permission::all());
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
