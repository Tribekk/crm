<?php

namespace App\Crm\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Crm\Enums\BoardType;
use App\Crm\Models\CrmBoard;

class BoardFactory extends Factory
{

    protected $model = CrmBoard::class;

    public function definition(): array
    {
        $list = [BoardType::ACTIVE_CLIENTS->value, BoardType::LEADS->value, BoardType::INACTIVE_CLIENTS->value];
        return [
            'title' => $this->faker->company(),
            'type' => $list[array_rand($list)],
        ];
    }
}
