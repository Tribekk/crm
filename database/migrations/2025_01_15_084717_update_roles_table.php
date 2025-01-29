<?php

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo(Permission::all());

        DB::select("TRUNCATE TABLE model_has_roles");
        DB::delete("DELETE FROM roles WHERE name = 'Администратор +'");
        DB::delete("DELETE FROM roles WHERE name = 'Менеджер по заявке'");

        /** @var User $user */
        $user = User::where('email', 'leliaoff@ya.ru')->first();
        $user->assignRole($role);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
