<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::delete("DELETE FROM permissions WHERE name = 'bids.read-all'");
        DB::delete("DELETE FROM permissions WHERE name = 'access-role.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'access-role.update'");
        DB::delete("DELETE FROM permissions WHERE name = 'access-permission.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.update-commission'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.update-paid'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.generate-range'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.hide-month'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.refresh-act'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.update'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.sign'");
        DB::delete("DELETE FROM permissions WHERE name = 'agent-acts.show-empty'");
        DB::delete("DELETE FROM permissions WHERE name = 'banks.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'banks.update'");
        DB::delete("DELETE FROM permissions WHERE name = 'commission.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'commission.update'");
        DB::delete("DELETE FROM permissions WHERE name = 'admin.settings'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.block'");
        DB::delete("DELETE FROM permissions WHERE name = 'agents.create'");
        DB::delete("DELETE FROM permissions WHERE name = 'agents.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'agents.update'");
        DB::delete("DELETE FROM permissions WHERE name = 'agents.block'");
        DB::delete("DELETE FROM permissions WHERE name = 'agents.change-manager'");
        DB::delete("DELETE FROM permissions WHERE name = 'agents.change-status'");
        DB::delete("DELETE FROM permissions WHERE name = 'bids.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'log-activity.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.create'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.update'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.read'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.auth'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.role-read'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.role-update'");
        DB::delete("DELETE FROM permissions WHERE name = 'users.delete'");

        Permission::firstOrCreate(['name' => 'user.read', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'user.write', 'section' => 'Пользователи']);
        Permission::firstOrCreate(['name' => 'user.auth', 'section' => 'Пользователи']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
