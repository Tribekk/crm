<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Department;
use Database\Factories\DepartmentFactory;
use Illuminate\Database\Seeder;

class DepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Руководитель',
            'Отдел Аналитики',
            'Отдел Тани Боровковой',
            'Отдел Дарьина Паши',
            'Отдел Долговой Алины',
            'Отдел Шпортало Анастасии',
            'Отдел Лосевой Юлии',
            'Отдел Ральниковой Дарьи',
        ];

        foreach ($data as $title) {
            if (Department::query()->where('title', $title)->exists()) {
                continue;
            }

            (new DepartmentFactory())->create(['title' => $title]);
        }
    }
}
