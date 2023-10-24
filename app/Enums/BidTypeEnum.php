<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Типы продукта
 *
 * @method static BidTypeEnum CONTRACT() Исполнение обязательств по контракту
 * @method static BidTypeEnum TENDER() Тендерная гарантия
 * @method static BidTypeEnum AVANS() Возврат аванса
 * @method static BidTypeEnum PROVISION() Обеспечение гарантийных обязательств
 * @method static BidTypeEnum FTS() ФТС
 * @method static BidTypeEnum TSAT() ЦАТ
 * @method static BidTypeEnum RAR() РАР
 * @method static BidTypeEnum IFNS() ИФНС
 * @method static BidTypeEnum CREDIT_ONCE() Разовый кредит
 * @method static BidTypeEnum CREDIT_NON_RENEWABLE() Невозобновляемая Кредитная Линия
 * @method static BidTypeEnum CREDIT_RENEWABLE() Возобновляемая кредитная линия
 * @method static BidTypeEnum CREDIT_FOR_CONTRACT() Кредит на исполнение контракта
 *
 */
class BidTypeEnum extends Enum
{
    public const CONTRACT = 0;
    public const TENDER = 1;
    public const AVANS = 2;
    public const PROVISION = 3;
    public const FTS = 4;
    public const TSAT = 5;
    public const RAR = 6;
    public const IFNS = 7;
    public const CREDIT_ONCE = 8;
    public const CREDIT_NON_RENEWABLE = 9;
    public const CREDIT_RENEWABLE = 10;
    public const CREDIT_FOR_CONTRACT = 11;
    
    private static array $titles = [
        self::CONTRACT => 'Исполнение обязательств по контракту',
        self::TENDER => 'Тендерная гарантия',
        self::AVANS => 'Возврат аванса',
        self::PROVISION => 'Обеспечение гарантийных обязательств',
        self::FTS => 'ФТС',
        self::TSAT => 'ЦАТ',
        self::RAR => 'РАР',
        self::IFNS => 'ИФНС',
        self::CREDIT_ONCE => 'Разовый кредит',
        self::CREDIT_NON_RENEWABLE => 'Невозобновляемая Кредитная Линия',
        self::CREDIT_RENEWABLE => 'Возобновляемая кредитная линия',
        self::CREDIT_FOR_CONTRACT => 'Кредит на исполнение контракта',
    ];
    
    /**
     * Список всех значений типов заявки: ключ - id типа, значение - текстовое представление типа
     *
     * @return array
     */
    public static function plainList(): array
    {
        $result = [];
    
        foreach (static::values() as $enum) {
            $result[$enum->getValue()] = $enum->getTitle();
        }
        
        return $result;
    }
    
    /**
     * @param mixed $value
     *
     * @return \App\Enums\BidTypeEnum
     */
    public static function from($value): BidTypeEnum
    {
        if (is_numeric($value)) {
            $value = (int)$value;
        }
        return parent::from($value);
    }
    
    /**
     * @param mixed $value
     *
     * @return bool
     */
    public static function isValid($value): bool
    {
        if (is_numeric($value)) {
            $value = (int)$value;
        }
        return parent::isValid($value);
    }
    
    /**
     * Получить наименование типа продукта
     *
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return self::$titles[$this->getValue()] ?? null;
    }
}
