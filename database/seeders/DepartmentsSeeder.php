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
            ['title' => 'Руководитель', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Аналитики', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Тани Боровковой', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Дарьина Паши', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Долговой Алины', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Шпортало Анастасии', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Лосевой Юлии', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Ральниковой Дарьи', 'is_analysts' => false, 'is_managers' => false],
            ['title' => 'Отдел Кашкаровой Натальи', 'is_analysts' => false, 'is_managers' => false],
        ];

        foreach ($data as $item) {
            if (Department::query()->where('title', $item['title'])->exists()) {
                continue;
            }
            (new DepartmentFactory())->create($item);
        }
    }
}
