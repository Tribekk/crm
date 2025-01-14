<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::firstOrCreate(['name' => 'users.create']);
        Permission::firstOrCreate(['name' => 'users.read']);
        Permission::firstOrCreate(['name' => 'users.update']);
        Permission::firstOrCreate(['name' => 'users.block']);
        Permission::firstOrCreate(['name' => 'users.auth']);
        Permission::firstOrCreate(['name' => 'users.role-read']);
        Permission::firstOrCreate(['name' => 'users.role-update']);
        Permission::firstOrCreate(['name' => 'users.delete']);

        Permission::firstOrCreate(['name' => 'agents.create']);
        Permission::firstOrCreate(['name' => 'agents.read']);
        Permission::firstOrCreate(['name' => 'agents.update']);
        Permission::firstOrCreate(['name' => 'agents.block']);
        Permission::firstOrCreate(['name' => 'agents.change-manager']);
        Permission::firstOrCreate(['name' => 'agents.change-status']);

        Permission::firstOrCreate(['name' => 'log-activity.read']);

        Permission::firstOrCreate(['name' => 'bids.read']);
        Permission::firstOrCreate(['name' => 'bids.read-all']);

        Permission::firstOrCreate(['name' => 'access-role.read']);
        Permission::firstOrCreate(['name' => 'access-role.update']);
        Permission::firstOrCreate(['name' => 'access-permission.read']);

        Permission::firstOrCreate(['name' => 'agent-acts.read']);
        Permission::firstOrCreate(['name' => 'agent-acts.update-commission']);
        Permission::firstOrCreate(['name' => 'agent-acts.update-paid']);
        Permission::firstOrCreate(['name' => 'agent-acts.generate-range']);
        Permission::firstOrCreate(['name' => 'agent-acts.hide-month']);
        Permission::firstOrCreate(['name' => 'agent-acts.refresh-act']);
        Permission::firstOrCreate(['name' => 'agent-acts.update']);
        Permission::firstOrCreate(['name' => 'agent-acts.sign']);
        Permission::firstOrCreate(['name' => 'agent-acts.show-empty']);

        Permission::firstOrCreate(['name' => 'banks.read']);
        Permission::firstOrCreate(['name' => 'banks.update']);

        Permission::firstOrCreate(['name' => 'commission.read']);
        Permission::firstOrCreate(['name' => 'commission.update']);

        Permission::firstOrCreate(['name' => 'admin.settings']);

        $role = Role::firstOrCreate(['name' => 'Менеджер по заявке']);
        $role->givePermissionTo(
            [
                'bids.read', 'bids.read-all'
            ]
        );

        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo(Permission::all());

        $roleSuperAdmin = Role::firstOrCreate(['name' => 'Администратор +']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

    }
}
