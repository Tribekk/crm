<?php

namespace App\Enums;

/**
 * Class PostScoringStateEnum
 * Состояния постскоринга анкеты
 *
 * @method static PostScoringStateEnum VALIDATION() Ошибки валидации
 * @method static PostScoringStateEnum REJECTED() Отказ
 * @method static PostScoringStateEnum ERROR() Непредвиденная ошибка
 * @method static PostScoringStateEnum SUCCESS() Успех
 * @method static PostScoringStateEnum NOTIFICATION() Уведомления
 * @method static PostScoringStateEnum WAITING() Ожидание
 *
 */
class PostScoringStateEnum extends AbstractEnum
{
    public const VALIDATION = 0;
    public const REJECTED = 1;
    public const ERROR = 2;
    public const SUCCESS = 3;
    public const NOTIFICATION = 4;
    public const WAITING = 5;
}
