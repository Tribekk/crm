<?php

namespace App\Service\Bid\Commission\Rates\Dto;

/**
 * Class AgentRateDto
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class AgentRateDto
{
    /** @var int ID пользователя */
    public int $user_id;

    /** @var float Процент агента с превышения */
    public float $excess;

    /** @var float Пригласительная ставка */
    public float $start_rate;

    /** @var float Коэффициент интегратора */
    public float $integrator_factor;

    /** @var float Процент возврата кешбэка по продукту */
    public float $cashback_percent;

    /** @var int Тип продукта */
    public int $type_product;

    /** @var string Банк к которому привязана ставка агента. Ставка по умолчанию - DEFAULT */
    public string $bank_slug;

}
