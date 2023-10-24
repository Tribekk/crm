<?php

namespace App\Enums;

/**
 * @method static AgentTagsEnum CANDIDATE_FOR_PREMIUM() Кандидаты в премиум
 * @method static AgentTagsEnum PROMISING() Перспективные
 * @method static AgentTagsEnum CORPORATE() Корпоративные
 * @method static AgentTagsEnum ALTERNATIVE() Альтернативные заявки
 * @method static AgentTagsEnum STANDARD() Стандартные
 * @method static AgentTagsEnum PREMIUM() Премиум
 * @method static AgentTagsEnum INTEGRATOR() Интеграторы
 * @method static AgentTagsEnum CREDIT() Кредиты
 */
class AgentTagsEnum extends AbstractEnum
{
    public const CANDIDATE_FOR_PREMIUM = 'CANDIDATE_FOR_PREMIUM';
    public const PROMISING = 'PROMISING';
    public const CORPORATE = 'CORPORATE';
    public const ALTERNATIVE = 'ALTERNATIVE';
    public const STANDARD = 'STANDART';
    public const PREMIUM = 'PREMIUM';
    public const INTEGRATOR = 'INTEGRATOR';
    public const CREDIT = 'CREDIT';
    
    /**
     * @var array
     */
    protected static array $texts = [
        self::CANDIDATE_FOR_PREMIUM => 'Кандидаты в премиум',
        self::PROMISING => 'Перспективные',
        self::CORPORATE => 'Корпоративные',
        self::ALTERNATIVE => 'Альтернативные заявки',
        self::STANDARD => 'Стандартные',
        self::PREMIUM => 'Премиум',
        self::INTEGRATOR => 'Интеграторы',
        self::CREDIT => 'Кредиты',
    ];
}
