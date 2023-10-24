<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Enums\Traits\ExtendedEnum;

/**
 * Class ContractTypeEnum
 *
 * @method static ContractTypeEnum CONTRACT_TYPE_PUBLIC() Тип контракта Государственный
 * @method static ContractTypeEnum CONTRACT_TYPE_KIK() Тип контракта КИК-Банк
 * @method static ContractTypeEnum CONTRACT_TYPE_KG() Тип контракта Коммерческая гарантия
 * @method static ContractTypeEnum CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL() Тип продукта Кредит на пополнение оборотных средств
 * @method static ContractTypeEnum CONTRACT_TYPE_CORPORATE() Тип продукта Корпоративная банковская гарантия
 * @method static ContractTypeEnum CONTRACT_TYPE_CORPORATE_CREDIT() Тип продукта Корпоративный кредит
 * @method static ContractTypeEnum CONTRACT_TYPE_LEASING() Тип продукта Лизинг
 * @method static ContractTypeEnum CONTRACT_TYPE_CRAUD_CREDIT() Тип продукта Крауд кредит
 * @package App\Enums
 */
class ContractTypeEnum extends Enum
{
    use ExtendedEnum;
    
    /** Тип контракта Государственный */
    public const CONTRACT_TYPE_PUBLIC = 0;
    
    /** Тип контракта КИК-Банк */
    public const CONTRACT_TYPE_KIK = 7;
    
    /** Тип продукта Кредит на пополнение оборотных средств */
    public const CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL = 11;
    
    /** Тип контракта Коммерческая гарантия */
    public const CONTRACT_TYPE_KG = 13;
    
    /** Тип продукта Корпоративная банковская гарантия */
    public const CONTRACT_TYPE_CORPORATE = 17;
    
    /** Тип контракта "Корпоративный кредит" */
    public const CONTRACT_TYPE_CORPORATE_CREDIT = 18;
   
    /** Тип контракта "Лизинг" */
    public const CONTRACT_TYPE_LEASING = 19;

    /** Тип контракта "Крауд кредит" */
    public const CONTRACT_TYPE_CRAUD_CREDIT = 21;
    
    protected static array $titles = [
        self::CONTRACT_TYPE_PUBLIC => 'Государственный контракт',
        self::CONTRACT_TYPE_KIK => 'Кредит на исполнение контракта',
        self::CONTRACT_TYPE_KG => 'Коммерческая гарантия',
        self::CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL => 'Кредит на пополнение оборотных средств',
        self::CONTRACT_TYPE_CORPORATE => 'Корпоративная банковская гарантия',
        self::CONTRACT_TYPE_CORPORATE_CREDIT => 'Корпоративный Кредит',
        self::CONTRACT_TYPE_LEASING => 'Лизинг',
        self::CONTRACT_TYPE_CRAUD_CREDIT => 'Крауд кредит',
    ];
    
    protected static array $shortTitles = [
        self::CONTRACT_TYPE_PUBLIC => 'БГ',
        self::CONTRACT_TYPE_KIK => 'КИК',
        self::CONTRACT_TYPE_KG => 'КГ',
        self::CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL => 'КОС',
        self::CONTRACT_TYPE_CORPORATE => 'КорпБГ',
        self::CONTRACT_TYPE_CORPORATE_CREDIT => 'КорпКредит',
        self::CONTRACT_TYPE_LEASING => 'Лизинг',
        self::CONTRACT_TYPE_CRAUD_CREDIT => 'КраудКредит',
    ];
    
    /**
     * Список всех значений типов заявки: ключ - id типа, значение - текстовое представление типа
     *
     * @return array
     */
    public static function plainList(): array
    {
        $result = [];
        
        /** @var BidTypeEnum $enum */
        foreach (static::values() as $enum) {
            $result[$enum->getValue()] = $enum->getTitle();
        }
        
        return $result;
    }
    
    /**
     * Маппинг типов заявки с типом контракта
     *
     * @var array|array[]
     */
    protected static array $bidTypesMap = [
        self::CONTRACT_TYPE_PUBLIC => [
            BidTypeEnum::CONTRACT,
            BidTypeEnum::TENDER,
            BidTypeEnum::AVANS,
            BidTypeEnum::PROVISION,
        ],
        self::CONTRACT_TYPE_KIK => [
            BidTypeEnum::CREDIT_ONCE,
            BidTypeEnum::CREDIT_NON_RENEWABLE,
        ],
        self::CONTRACT_TYPE_KG => [
            BidTypeEnum::CONTRACT,
            BidTypeEnum::TENDER,
            BidTypeEnum::AVANS,
        ],
        self::CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL => [
            BidTypeEnum::CREDIT_ONCE,
            BidTypeEnum::CREDIT_NON_RENEWABLE,
        ],
        self::CONTRACT_TYPE_CORPORATE => [
            BidTypeEnum::CONTRACT,
            BidTypeEnum::TENDER,
            BidTypeEnum::AVANS,
            BidTypeEnum::PROVISION,
        ],
        self::CONTRACT_TYPE_CORPORATE_CREDIT => [
            BidTypeEnum::CREDIT_ONCE,
            BidTypeEnum::CREDIT_NON_RENEWABLE,
            BidTypeEnum::CREDIT_RENEWABLE,
            BidTypeEnum::CREDIT_FOR_CONTRACT,
        ],
        self::CONTRACT_TYPE_LEASING => [
            BidTypeEnum::CREDIT_ONCE,
            BidTypeEnum::CREDIT_NON_RENEWABLE,
        ],
        self::CONTRACT_TYPE_CRAUD_CREDIT => [
            BidTypeEnum::CREDIT_ONCE,
            BidTypeEnum::CREDIT_NON_RENEWABLE,
        ],
    ];
    
    /**
     * @param mixed $value
     *
     * @return static
     */
    public static function from($value): ContractTypeEnum
    {
        if (is_numeric($value)) {
            $value = (int)$value;
        }
        return parent::from($value);
    }
    
    /**
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return self::$titles[$this->getValue()] ?? null;
    }
    
    /**
     * @return null|string
     */
    public function getShortTitle(): ?string
    {
        return self::$shortTitles[$this->getValue()] ?? null;
    }
    
    /**
     * Получить возможные типы заявки для типа контракта
     *
     * @return array
     */
    public function getBidTypes(): array
    {
        return self::$bidTypesMap[$this->getValue()];
    }
}
