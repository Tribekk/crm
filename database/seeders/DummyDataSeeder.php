<?php

namespace Database\Seeders;

use App\Crm\Database\Seeds\TestDealsSeeder;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DepartmentsSeeder::class);
        $this->call(TestDealsSeeder::class);
        $this->call(TaskTypesSeeder::class);
        $this->call(TasksSeeder::class);
    }
}
