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

        Permission::firstOrCreate(['name' => 'log-activity.read']);

        Permission::firstOrCreate(['name' => 'bids.create']);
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


        $role = Role::firstOrCreate(['name' => 'agent']);
        $role->givePermissionTo(
            [
                'bids.read-all'
            ]
        );
        $role = Role::firstOrCreate(['name' => 'manager']);
        $role->givePermissionTo(
            [
                'bids.create', 'bids.read'
            ]
        );

        $role = Role::firstOrCreate(['name' => 'admin']);
        $role->givePermissionTo(Permission::all());

        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

    }
}
