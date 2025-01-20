<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\GenderEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        $this->createAdmin();
    }

    private function createAdmin(): void
    {
        $role = Role::firstOrCreate(['name' => 'Администратор']);
        $role->givePermissionTo(Permission::all());

        $superAdmin = User::updateOrCreate(
            [
                'email' => 'leliaoff@ya.ru',
            ],
            [
                'fio' => 'Полукова Елена Игоревна',
                'last_name' => 'Полукова',
                'first_name' => 'Елена',
                'middle_name' => 'Игоревна',
                'gender' => GenderEnum::FEMALE,
                'phone' => '+79608554569',
                'email' => 'leliaoff@ya.ru',
                'type' => 'employee',
                'password' => 'pHl?k9U1!f4A',
            ]
        );
        $superAdmin->assignRole($role);
    }
}
