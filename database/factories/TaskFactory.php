<?php

namespace Database\Factories;

use App\Enums\Tasks\TaskStatus;
use App\Models\Task;
use App\Models\TaskType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'status' => $this->faker->randomElement(TaskStatus::plain()),
            'type_id' => TaskType::factory(),
            'title' => ucfirst($this->faker->words(3, true)),
            'author_id' => User::factory(),
            'responsible_id' => User::factory(),
            'planned_date' => now()->addHours(rand(5, 72)),
            'finish_date' => function (array $attributes) {
                /** @var TaskStatus $status */
                $status = $attributes['status'];
                if ($status === TaskStatus::FINISHED) {
                    return now()->addHours(rand(5, 100));
                }
                return null;
            },
            'start_date' => function (array $attributes) {
                /** @var TaskStatus $status */
                $status = $attributes['status'];
                if ($status !== TaskStatus::NEW) {
                    return now()->addHours(rand(1, 48));
                }
                return null;
            },
            'message' => $this->faker->paragraph(1),
            'taskable_id' => function (array $attributes) {
                return $attributes['responsible_id'];
            },
            'taskable_type' => User::class,
        ];
    }

    public function custom(Model $model): static
    {
        return $this->state(fn(array $attributes) => [
            'taskable_id' => $model->getAttribute('id'),
            'taskable_type' => get_class($model),
        ]);
    }
}

