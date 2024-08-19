<?php

namespace App\Crm\Database\Factories;

use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealSourceType;
use App\Models\User;
use Database\Factories\UserFactory;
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
            'responsible_user_id' => (new UserFactory())->employee(),
            'creator_user_id' => (new UserFactory())->employee(),
            'manager_user_id' => (new UserFactory())->employee(),
            'title' => $this->faker->company,
            'exec_sum' => $this->faker->randomFloat(10_000, 1_000_000),
            'credit_sum' => $this->faker->randomFloat(10_000, 1_000_000),
            'budget_company' => $this->faker->randomFloat(10_000, 1_000_000),
            'budget_agent' => $this->faker->randomFloat(10_000, 1_000_000),
            'client_type' => $this->faker->randomElement(DealClientType::plain()),
            'product_type' => $this->faker->randomElement(DealProductType::plain()),
            'source_type' => $this->faker->randomElement(DealSourceType::plain()),
            'state' => function (array $attributes) {
                /** @var CrmBoard $board */
                $board = CrmBoard::query()->find($attributes['board_id']);
                $states = $board->type->getStates();
                return $states[array_rand($states)]->value;
            },
        ];
    }
}
