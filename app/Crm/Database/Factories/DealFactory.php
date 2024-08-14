<?php

namespace App\Crm\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;

class DealFactory extends Factory
{
    protected $model = CrmDeal::class;

    public function definition(): array
    {
        return [
            'company_id' => CrmCompany::factory(),
            'board_id' => CrmBoard::factory(),
            'responsible_user_id' => User::factory(),
            'creator_user_id' => User::factory(),
            'title' => $this->faker->company,
            'sum' => $this->faker->randomFloat(10_000, 1_000_000),
            'state' => function (array $attributes) {
                /** @var CrmBoard $board */
                $board = CrmBoard::query()->find($attributes['board_id']);
                $states = $board->type->getStates();
                return $states[array_rand($states)]->value;
            },
        ];
    }
}
