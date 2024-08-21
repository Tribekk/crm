<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TaskType;
use Database\Factories\TaskTypeFactory;
use Illuminate\Database\Seeder;

class TaskTypesSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Связаться',
            'БО/НД',
            'Отработка запрос',
            'Возврат',
            'Тип 0,25',
            'Тип 0,5',
            'Тип 1',
            'Тип 1,5',
            'Тип 2',
            'Тип 3',
            'Тип 4',
            'Тип 5',
            'Тип 6',
            'Тип 7',
            'Тип 8',
            'Тип 9',
            'Тип 12',
            'Тип 15',
            'Тип 18',
        ];

        foreach ($data as $title) {
            if (TaskType::query()->where('title', $title)->exists()) {
                continue;
            }

            (new TaskTypeFactory())->create(['title' => $title]);
        }
    }
}
