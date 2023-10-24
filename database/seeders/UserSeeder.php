<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\GenderEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userAgent = User::create(
            [
                'fio' => 'Яценко Андрей Владимирович',
                'last_name' => 'Яценко',
                'first_name' => 'Андрей',
                'middle_name' => 'Владимирович',
                'gender' => GenderEnum::MALE,
                'phone' => '79000000000',
                'email' => 'test-employee@yofin.ru',
                'type' => 'employee',
                'password' => '1123443255',
            ]
        );
        $userAgent->assignRole('employee');

        $superAdmin = User::create(
            [
                'fio' => 'Яценко Андрей Владимирович',
                'last_name' => 'Яценко',
                'first_name' => 'Андрей',
                'middle_name' => 'Владимирович',
                'gender' => GenderEnum::MALE,
                'phone' => '79000000000',
                'email' => 'admin@yofin.ru',
                'type' => 'employee',
                'password' => '1123443255',
            ]
        );

        $superAdmin->assignRole('super-admin');
    }
}
