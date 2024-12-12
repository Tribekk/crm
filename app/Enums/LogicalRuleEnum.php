<?php

declare(strict_types=1);

namespace App\Enums;

use App\Service\LogicalRule\RuleCalculates\DefaultRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\LegalFormRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\LicensesRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\MspRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\PatentRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\ProductRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\SignerRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\StatusRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\TaxationRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\TypesRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\UsersRuleCalculate;
use App\Service\LogicalRule\RuleCalculates\YoungRuleCalculate;

/**
 * Enum LogicalRuleEnum
 *
 * @package App\Enums
 */
enum LogicalRuleEnum: string
{
    /** @var string Правило по-умолчанию - всегда TRUE */
    case DEFAULT = 'default';

    /** @var string Типы пользователя */
    case USERS = 'users';

    /** @var string Статус заявки */
    case STATUS = 'status';

    /** @var string Организационно-правовая форма */
    case LEGAL_FORM = 'legal_form';

    /** @var string Подписант */
    case SIGNER = 'signer';

    /** @var string МСП */
    case MSP = 'msp';

    /** @var string Патент */
    case PATENT = 'patent';

    /** @var string Типы заявки */
    case TYPES = 'types';

    /** @var string Продукт */
    case PRODUCT = 'PRODUCT';

    /** @var string Система налогообложения */
    case TAXATION = 'taxation';

    /** @var string Наличие лицензий */
    case LICENSES = 'licenses';

    /**
     * Получить класс для вычисления правила
     *
     * @return string
     */
    public function getCalculateClass(): string
    {
        return match($this)
        {
            self::DEFAULT => DefaultRuleCalculate::class,
            self::USERS => UsersRuleCalculate::class,
            self::STATUS => StatusRuleCalculate::class,
            self::LEGAL_FORM => LegalFormRuleCalculate::class,
            self::SIGNER => SignerRuleCalculate::class,
            self::PATENT => PatentRuleCalculate::class,
            self::TYPES => TypesRuleCalculate::class,
            self::PRODUCT => ProductRuleCalculate::class,
            self::TAXATION => TaxationRuleCalculate::class,
            self::LICENSES => LicensesRuleCalculate::class,
        };
    }
}
