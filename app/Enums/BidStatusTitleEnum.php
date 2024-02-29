<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class BidStatusTitleEnum
 * Статусы заявок
 *
 * @method static BidStatusTitleEnum DRAFT() Черновик
 * @method static BidStatusTitleEnum PASSED_TO_BANK() Направлена
 * @method static BidStatusTitleEnum PROPOSAL_PREPARATION() Подготовка условий
 * @method static BidStatusTitleEnum PROPOSAL_SENT() Одобрено
 * @method static BidStatusTitleEnum PROPOSAL_ACCEPTED() Принята
 * @method static BidStatusTitleEnum RELEASED() Выдана
 * @method static BidStatusTitleEnum CLIENT_DECLINED() Неактуальна
 * @method static BidStatusTitleEnum BANK_DECLINED() Отказ
 * @method static BidStatusTitleEnum PRESCORE_DECLINED() Не допущена
 * @method static BidStatusTitleEnum RETURNED_TO_REWORK() Доработка
 * @method static BidStatusTitleEnum WAITING_SIGNING() Ожидает подписания
 * @method static BidStatusTitleEnum CLOSED() Истекла
 * @method static BidStatusTitleEnum VERIFY() Проверка корректности
 * @method static BidStatusTitleEnum REMOVED() Удалена
 * @method static BidStatusTitleEnum MATCHING() Предложен проект
 * @method static BidStatusTitleEnum REVIEW() Рассмотрение
 *
 * @method static BidStatusTitleEnum from($value)
 *
 * @package App\Enums
 */
class BidStatusTitleEnum extends Enum
{
    private const DRAFT = 'Черновик';
    private const PASSED_TO_BANK = 'Направлена';
    private const PROPOSAL_PREPARATION = 'Подготовка условий';
    private const PROPOSAL_SENT = 'Одобрено';
    private const PROPOSAL_ACCEPTED = 'Принята';
    private const RELEASED = 'Выдана';
    private const CLIENT_DECLINED = 'Неактуальна';
    private const BANK_DECLINED = 'Отказ Банка';
    private const PRESCORE_DECLINED = 'Не допущена';
    private const RETURNED_TO_REWORK = 'Доработка';
    private const WAITING_SIGNING = 'Ожидает подписания';
    private const CLOSED = 'Истекла';
    private const VERIFY = 'Проверка корректности';
    private const REMOVED = 'Удалена';
    private const MATCHING = 'Предложен проект';
    private const REVIEW = 'Рассмотрение';

    public const STATUS_MAP = [
        0 => 'Не допущена',
        1 => 'Выбор банка',
        2 => 'Черновик',
        3 => 'Направлена',
        4 => 'Подготовка условий',
        5 => 'Одобрено',
        6 => 'Принята',
        7 => 'Выдана',
        10 => 'Неактуальна',
        11 => 'Отказ Банка',
        12 => 'Не допущена',
        13 => 'Доработка',
        15 => 'Ожидает подписания',
        16 => 'Истекла',
        17 => 'Проверка корректности',
        18 => 'Удалена',
        19 => 'Предложен проект',
        20 => 'Рассмотрение',
    ];
}
