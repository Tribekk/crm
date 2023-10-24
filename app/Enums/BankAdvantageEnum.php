<?php

namespace App\Enums;

/**
 */
class BankAdvantageEnum extends AbstractEnum
{
    public const DEPOSIT = 'DEPOSIT';
    public const NO_DEPOSIT = 'NO_DEPOSIT';
    public const DEPOSIT_STATE = 'DEPOSIT_STATE';
    public const GUARANTOR = 'GUARANTOR';
    public const GOS = 'GOS';
    
    
    public static array $titles = [
        self::DEPOSIT => 'Залог',
        self::NO_DEPOSIT => 'Без залога',
        self::DEPOSIT_STATE => 'Под залог недвижимости',
        self::GUARANTOR => 'Поручительство',
        self::GOS => 'С гос поддержкой',
    ];
    
    /**
     * @param mixed $value
     *
     * @return self
     */
    public static function from($value): self
    {
        return parent::from($value);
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
