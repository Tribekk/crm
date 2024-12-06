<?php

namespace App\Crm\Database\Factories;

use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealSourceChannel;
use App\Crm\Enums\DealSourceType;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    protected $model = CrmDeal::class;

    public function definition(): array
    {
        $creditSum = rand(10_000, 1_000_000);
        $execSum = rand(10_000, 1_000_000);

        $titles = [
            sprintf('БГ %s %s', DealProductType::FZ_44->getTitle(), number_format($execSum, 0, ',', ' ')),
            sprintf('БГ %s %s', DealProductType::FZ_223->getTitle(), number_format($execSum, 0, ',', ' ')),
            sprintf('БГ %s %s', DealProductType::FZ_615->getTitle(), number_format($execSum, 0, ',', ' ')),
            sprintf('КБГ на %s', number_format($execSum, 2, ',', ' ')),
            sprintf('Кредит на %s', number_format($creditSum, 2, ',', ' ')),
            sprintf('ТЗ на %s', number_format($execSum, 2, ',', ' ')),
        ];

        return [
            'company_id' => CrmCompany::factory(),
            'board_id' => CrmBoard::factory(),
            'responsible_user_id' => (new UserFactory())->employee(),
            'creator_user_id' => (new UserFactory())->employee(),
            'manager_user_id' => (new UserFactory())->employee(),
            'title' => $this->faker->randomElement($titles),
            'exec_sum' => $execSum,
            'credit_sum' => $creditSum,
            'budget_company' => $this->faker->randomFloat(10_000, 1_000_000),
            'budget_agent' => $this->faker->randomFloat(10_000, 1_000_000),
            'client_type' => $this->faker->randomElement(DealClientType::plain()),
            'product_type' => $this->faker->randomElement(DealProductType::plain()),
            'source_type' => $this->faker->randomElement(DealSourceType::plain()),
            'source_channel' => $this->faker->randomElement(DealSourceChannel::plain()),
            'state' => function (array $attributes) {
                /** @var CrmBoard $board */
                $board = CrmBoard::query()->find($attributes['board_id']);
                $states = $board->type->getStates();
                return $states[array_rand($states)]->value;
            },
        ];
    }
}
