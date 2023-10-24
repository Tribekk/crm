<?php

namespace App\Models\Bids;

use Ramsey\Uuid\Uuid;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Casts\Commission\CastDesiredDiscountInfo;

/**
 * Class Commission
 *
 * @property string $bid_id Заявка для которой рассчитана комиссия
 * @property float $final_commission Итоговая Комиссия БГ
 * @property float $basic_commission Базовая Комиссия по тарифу (данное значение включает в себя так же базовое КВ агента)
 * @property float $bank_commission Комиссия банка
 *
 * @property float $reward_value КВ агента в рублях от комиссии по тарифу
 * @property float $reward_excess КВ агента в рублях от превышения комиссии по тарифу
 * @property float $reward_percent КВ агента в процентах. Синхронизируется с agent_request_rewards.bg_reward_percent из assist24
 * @property float $final_reward Итоговое КВ агента в рублях
 * @property float $final_reward_percent КВ % агента от итоговой суммы
 * @property float $tariff_value Значение тарифа из таблицы тарифов (рубли либо проценты) на момент расчета
 * @property string $tariff_type Тип тарифа
 * @property float $discount Скидка на комиссию, %
 * @property float $discount_sum Скидка на комиссию в рублях
 * @property object $note Примечания к расчету
 * @property mixed $sub_rewards
 * @property DesiredDiscountInfo $desired_discount_info Данные по запрошенной агентом скидке
 *
 * @property float $actual_bank_netto_percent           Эффективная ставка банка
 * @property float $actual_bank_brutto_percent          Фактическая ставка банка
 * @property  float $integration_final_reward_percent Итоговое КВ агента с вычетом интегратора @deprecated
 * @property  float $integration_desired_reward_value Итоговое КВ агента от комиссии банка с вычетом интегратора @deprecated
 * @property  float $integration_final_reward Итоговое КВ агента от комиссии банка с вычетом интегратора @deprecated
 * @property  float $yocoin_used Количество использованных монет yocoin
 *
 * @property  ?float $yofin_profit                Доход YoFin
 * @property  ?float $yofin_discount                Скидка за счет YoFin
 *
 * Под удаление
 * @property float $basic_commission_and_reward      Итоговый тариф + КВ
 * @property float $actual_rate                      Факт. % годовых

 * @property float $effective_tariff_value           Итоговый процент годовых банка с учетов скидок и повышающих коэффициентов
 * @property float $integrator_factor_sum            Скидка интегратора на комиссию в рублях
 * @property float $integrator_factor_percent        Скидка интегратора на комиссию, %
 * @property  ?float $yorobot_reward                   Доход Yorobot в рублях
 *
 *
 * @property-read Bid $bid
 *
 * @package     App\Models
 *
 */
class Commission extends Model
{
    use HasUuids, HasFactory, ChangeModelTrait;

    /** @var string[] */
    protected $guarded = ['id'];

    /** @var string[] */
    protected $casts = [
        'note' => 'object',
        'sub_rewards' => 'object',
        'basic_commission' => 'float',
        'final_commission' => 'float',
        'bank_commission' => 'float',
        'final_reward' => 'float',
        'final_reward_percent' => 'float',
        'reward_value' => 'float',
        'reward_excess' => 'float',
        'finalReward' => 'float',

        'yofin_profit' => 'float',
        'desired_discount_info' => CastDesiredDiscountInfo::class,
        'effective_tariff_value' => 'float',
    ];

    /**
     * Заявка
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo|Bid
     */
    public function bid()
    {
        return $this->belongsTo(Bid::class);
    }

    /**
     * КВ по заявке для пользователя
     *
     * @return object
     */
    public function getRewardByUserType(string $type)
    {
        return CommissionHelper::getRewardByUserType($type, $this->sub_rewards);
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }
}
