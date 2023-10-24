<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Enums\Traits\WithTitle;
use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\ExtendedEnum;

/**
 * Class BidStatusEnum
 * Статусы заявок
 *
 * @method static BidStatusEnum NOT_ADMITTED() Не допущена
 * @method static BidStatusEnum NOT_COMPLETED() Подача не завершена
 * @method static BidStatusEnum DRAFT() Черновик
 * @method static BidStatusEnum PASSED_TO_BANK() Направлена
 * @method static BidStatusEnum PROPOSAL_PREPARATION() Подготовка
 * @method static BidStatusEnum PROPOSAL_SENT() Одобрено
 * @method static BidStatusEnum PROPOSAL_ACCEPTED() Принята
 * @method static BidStatusEnum RELEASED() Выдана
 * @method static BidStatusEnum CLIENT_DECLINED() Неактуальна
 * @method static BidStatusEnum BANK_DECLINED() Отказ
 * @method static BidStatusEnum PRESCORE_DECLINED() Не допущена
 * @method static BidStatusEnum RETURNED_TO_REWORK() Доработка
 * @method static BidStatusEnum WAITING_SIGNING() Ожидает подписания
 * @method static BidStatusEnum CLOSED() Истекла
 * @method static BidStatusEnum VERIFY() Проверка корректности
 * @method static BidStatusEnum REMOVED() Удалена
 * @method static BidStatusEnum MATCHING() Предложен проект
 * @method static BidStatusEnum REVIEW() Рассмотрение
 *
 * @package  App\Enums
 */
class BidStatusEnum extends Enum implements HasTitle
{
    use ExtendedEnum, WithTitle;
    
    public const NOT_ADMITTED = 0;
    public const NOT_COMPLETED = 1;
    public const DRAFT = 2;
    public const PASSED_TO_BANK = 3;
    public const PROPOSAL_PREPARATION = 4;
    public const PROPOSAL_SENT = 5;
    public const PROPOSAL_ACCEPTED = 6;
    public const RELEASED = 7;
    public const CLIENT_DECLINED = 10;
    public const BANK_DECLINED = 11;
    public const PRESCORE_DECLINED = 12;
    public const RETURNED_TO_REWORK = 13;
    public const WAITING_SIGNING = 15;
    public const CLOSED = 16;
    public const VERIFY = 17;
    public const REMOVED = 18;
    public const MATCHING = 19;
    public const REVIEW = 20;
    
    /**
     * @var array|string[]
     */
    public static array $titles = [
        self::NOT_ADMITTED => 'Не допущена',
        self::NOT_COMPLETED => 'Подача не завершена',
        self::DRAFT => 'Черновик',
        self::PASSED_TO_BANK => 'Направлена',
        self::PROPOSAL_PREPARATION => 'Подготовка',
        self::PROPOSAL_SENT => 'Одобрено',
        self::PROPOSAL_ACCEPTED => 'Принята',
        self::RELEASED => 'Выдана',
        self::CLIENT_DECLINED => 'Неактуальна',
        self::BANK_DECLINED => 'Отказ',
        self::PRESCORE_DECLINED => 'Не допущена',
        self::RETURNED_TO_REWORK => 'Доработка',
        self::WAITING_SIGNING => 'Ожидает подписания',
        self::CLOSED => 'Истекла',
        self::VERIFY => 'Проверка корректности',
        self::REMOVED => 'Удалена',
        self::MATCHING => 'Предложен проект',
        self::REVIEW => 'Рассмотрение',
    ];
    
    /**
     * @return array
     */
    public static function releaseStatuses(): array
    {
        return [
            self::RELEASED()->getValue(),
            self::CLOSED()->getValue(),
        ];
    }
    
    /**
     * Определяем, относится ли статус в 'Выданным'
     *
     * @return bool
     */
    public function consideredReleased(): bool
    {
        return in_array($this->getValue(), self::releaseStatuses());
    }
    
    /**
     * @param mixed $value
     *
     * @return static
     */
    public static function from($value): self
    {
        if (is_numeric($value)) {
            $value = (int)$value;
        }
        return parent::from($value);
    }
    
    /**
     * @return array
     */
    public static function approvedStatuses(): array
    {
        return [
            self::PROPOSAL_ACCEPTED()->getValue(),
        ];
    }
    
    /**
     * @return array
     */
    public static function declinedStatuses(): array
    {
        return [
            self::NOT_ADMITTED()->getValue(),
            self::NOT_COMPLETED()->getValue(),
            self::DRAFT()->getValue(),
            self::REMOVED()->getValue(),
        ];
    }
    
    public static function statisticStatus(): array
    {
        return  [
            self::DRAFT()->getValue(),
            self::PASSED_TO_BANK()->getValue(),
            self::RETURNED_TO_REWORK()->getValue(),
            self::BANK_DECLINED()->getValue(),
            self::PROPOSAL_SENT()->getValue(),
            self::PRESCORE_DECLINED()->getValue(),
            self::RELEASED()->getValue(),
        ];
    }
}
