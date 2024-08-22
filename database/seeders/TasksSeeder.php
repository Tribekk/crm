<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TaskType;
use App\Models\User;
use Database\Factories\TaskFactory;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class TasksSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->where('type', 'employee')->get();
        $taskTypes = TaskType::query()->get();

        if ($users->isEmpty()) {
            $users = (new UserFactory(5))->employee()->create();
        }

        if ($taskTypes->isEmpty()) {
            $this->call(TaskTypesSeeder::class);
            $taskTypes = TaskType::query()->get();
        }

        (new TaskFactory(50))->recycle($users)->recycle($taskTypes)->create();
    }
}
