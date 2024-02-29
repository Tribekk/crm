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
 * @method static BidStatusEnum PROPOSAL_PREPARATION() Подготовка условий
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

    /** @var int Не допущена */
    public const NOT_ADMITTED = 0;

    /** @var int Подача не завершена */
    public const NOT_COMPLETED = 1;

    /** @var int Черновик */
    public const DRAFT = 2;

    /** @var int Направлена */
    public const PASSED_TO_BANK = 3;

    /** @var int Подготовка условий */
    public const PROPOSAL_PREPARATION = 4;

    /** @var int Одобрено */
    public const PROPOSAL_SENT = 5;

    /** @var int Принята */
    public const PROPOSAL_ACCEPTED = 6;

    /** @var int Выдана */
    public const RELEASED = 7;

    /** @var int Неактуальна */
    public const CLIENT_DECLINED = 10;

    /** @var int Отказ */
    public const BANK_DECLINED = 11;

    /** @var int Не допущена */
    public const PRESCORE_DECLINED = 12;

    /** @var int Доработка */
    public const RETURNED_TO_REWORK = 13;

    /** @var int Ожидает подписания */
    public const WAITING_SIGNING = 15;

    /** @var int Истекла */
    public const CLOSED = 16;

    /** @var int Проверка корректности */
    public const VERIFY = 17;

    /** @var int Удалена */
    public const REMOVED = 18;

    /** @var int Предложен проект */
    public const MATCHING = 19;

    /** @var int Рассмотрение */
    public const REVIEW = 20;

    /**
     * @var array|string[]
     */
    public static array $titles = [
        self::NOT_ADMITTED => 'Не допущена',
        self::NOT_COMPLETED => 'Подача не завершена',
        self::DRAFT => 'Черновик',
        self::PASSED_TO_BANK => 'Направлена',
        self::PROPOSAL_PREPARATION => 'Подготовка условий',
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
