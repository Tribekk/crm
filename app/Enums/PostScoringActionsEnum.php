<?php

namespace App\Enums;

/**
 * Class PostScoringActionsEnum
 * Действия, которые можно добавить к состояниям анкеты AnketaResponseStateEnum
 *
 * @method static PostScoringActionsEnum REFRESH_BALANCES() Рефреш балансов
 * @method static PostScoringActionsEnum REFRESH_BID() Рефреш заявки
 *
 */
class PostScoringActionsEnum extends AbstractEnum
{
    public const REFRESH_BALANCES = 0;
    
    public const REFRESH_BID = 1;
}
