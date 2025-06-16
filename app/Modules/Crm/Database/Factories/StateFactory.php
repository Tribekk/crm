<?php

namespace App\Modules\Crm\Database\Factories;

use App\Modules\Crm\Enums\BoardType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmState;
use Illuminate\Database\Eloquent\Factories\Factory;

class StateFactory extends Factory
{

    protected $model = CrmState::class;

    public function definition(): array
    {
        $boardId = CrmBoard::factory();
        return [
            'name' => $this->faker->title(),
            'board_id' => $boardId,
            'title' => $this->faker->title(),
            'color' => $this->faker->title(),
            'priority' => 0,
        ];
    }
}
