<?php

namespace App\Service\Bid\Commission;

use App\Enums\UserTypeEnum;

class CommissionHelper
{
    /**
     * Получение расчета комиссии - % годовых
     *
     * @param float $value Ставка комиссии. Процент либо фиксированная сумма.
     * @param float $sum Сумма заявки
     * @param int $period Срок в днях.
     *
     * @return float
     */
    public static function calculateCommissionYear(float $value, float $sum, int $period): float
    {
        /** ({Годовая ставка} / {Дней в году}) * {Срок} */
        $daysAmount = 365 + ((int)date("L"));
        $percent = ($value / $daysAmount) * $period;

        /** ({Сумма БГ} * {Процент}) / 100 */
        return ($sum * $percent) / 100;
    }

    /**
     * Получение расчета комиссии - % годовых
     *
     * @param float $value Ставка комиссии. Процент либо фиксированная сумма.
     * @param float $sum Сумма заявки
     * @param int $period Срок в днях.
     *
     * @return float
     */
    public static function calculatePercentYear(float $commission, float $sum, int $period): float
    {
        return ($commission / $period * 365) / $sum * 100;

    }

    /**
     * @param string $type
     * @param mixed $reward
     *
     * @return mixed
     */
    public static function getRewardByUserType(string $type, mixed $reward): mixed
    {
        switch ($type) {
            case UserTypeEnum::TYPE_ENTITY:
            case UserTypeEnum::TYPE_ADMIN:
                return $reward->main ?? $reward->agent ?? null;
            case UserTypeEnum::TYPE_AGENT:
                return $reward->agent ?? null;
            case UserTypeEnum::TYPE_SUB_AGENT:
                return $reward->sub_agent ?? null;
            default:
                return null;
        }
    }
}
