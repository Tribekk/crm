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
        // $this->createAgent();
        $this->createAdmin();
    }

    private function createAgent()
    {
        $userAgent = User::updateOrCreate(
            [
                'email' => 'test-employee@yofin.ru',
            ],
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
        $userAgent->assignRole('manager');
    }

    private function createAdmin()
    {
        $superAdmin = User::updateOrCreate(
            [
                'email' => 'admin@yofin.ru',
            ],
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
