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
            'БО/НД',
            'Отработка запрос',
        ];

        foreach ($data as $title) {
            if (TaskType::query()->where('title', $title)->exists()) {
                continue;
            }

            (new TaskTypeFactory())->create(['title' => $title]);
        }
    }
}
