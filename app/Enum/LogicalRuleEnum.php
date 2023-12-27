<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Enum LogicalRuleEnum
 *
 * @package App\Enums
 */
enum LogicalRuleEnum: string
{
    /** @var string Правило по-умолчанию - всегда TRUE */
    case DEFAULT = 'default';

    /** @var string Статус заявки */
    case STATUS = 'status';

    /** @var string Предыдущий статус заявки */
    case BEFORE_STATUS = 'before_status';

    /** @var string Организационно-правовая форма */
    case LEGAL_FORM = 'legal_form';

    /** @var string Подписант */
    case SIGNER = 'signer';

    /** @var string Молодая компания */
    case YOUNG = 'young';

    /** @var string МСП */
    case MSP = 'msp';

    /** @var string Патент */
    case PATENT = 'patent';

    /** @var string Типы заявки */
    case TYPES = 'types';

    /** @var string Система налогообложения */
    case TAXATION = 'taxation';

    /** @var string Наличие лицензий */
    case LICENSES = 'licenses';
}
