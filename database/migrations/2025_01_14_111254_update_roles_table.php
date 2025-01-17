<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    private const RU = [
        'super-admin' => 'Администратор +',
        'admin' => 'Администратор',
        'agent' => 'Агент',
        'manager' => 'Менеджер по заявке',
    ];
    private const EN = [
        'Администратор +' => 'super-admin',
        'Администратор' => 'admin',
        'Агент' => 'agent',
        'Менеджер по заявке' => 'manager',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $roles = Role::all();
        foreach ($roles as $role) {
            if (empty(self::RU[$role->name] ?? null)) {
                continue;
            }
            $role->name = self::RU[$role->name];
            $role->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $roles = Role::all();
        foreach ($roles as $role) {
            if (empty(self::EN[$role->name] ?? null)) {
                continue;
            }
            $role->name = self::EN[$role->name];
            $role->save();
        }
    }
};
