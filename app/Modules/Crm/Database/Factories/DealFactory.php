<?php

namespace App\Modules\Crm\Database\Factories;

use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use Carbon\Carbon;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    protected $model = CrmDeal::class;

    public function definition(): array
    {
        $creditSum = rand(10_000, 1_000_000);
        $execSum = rand(10_000, 1_000_000);
        $preliminaryBudget = rand(10_000, 1_000_000);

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
            'planned_date' => Carbon::now()->addMonth(),
            'exec_sum' => $execSum,
            'credit_sum' => $creditSum,
            'preliminary_budget' => $preliminaryBudget,
            'client_type' => $this->faker->randomElement(DealClientType::plain()),
            'product_type' => $this->faker->randomElement(DealProductType::plain()),
            'product_purpose' => $this->faker->randomElement(DealProductPurpose::plain()),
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
