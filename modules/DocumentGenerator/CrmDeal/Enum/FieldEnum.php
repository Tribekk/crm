<?php

declare(strict_types=1);

namespace Modules\DocumentGenerator\CrmDeal\Enum;

use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

/**
 * Class FieldEnum
 *
 * @package Modules\DocumentGenerator\Enum
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum FieldEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case ORGANIZATION_FULL_NAME = 'organization_full_name';
    case ORGANIZATION_SHORT_NAME = 'organization_short_name';
    case ORGANIZATION_ADDRESS = 'organization_address';
    case ORGANIZATION_INN = 'organization_inn';
    case ORGANIZATION_KPP = 'organization_kpp';
    case ORGANIZATION_DIRECTOR_FIO = 'organization_director_fio';
    case ORGANIZATION_DIRECTOR_SHORT_FIO = 'organization_director_short_fio';
    case ORGANIZATION_ACCOUNTANT_FIO = 'organization_accountant_fio';
    case ORGANIZATION_ACCOUNTANT_SHORT_FIO = 'organization_accountant_short_fio';

    case CLIENT_FULL_NAME = 'client_full_name';
    case CLIENT_SHORT_NAME = 'client_short_name';
    case CLIENT_ADDRESS = 'client_address';
    case CLIENT_INN = 'client_inn';
    case CLIENT_KPP = 'client_kpp';
    case DEAL_COMMISSION_BUDGET = 'deal_commission_budget';
    case DEAL_COMMISSION_VAT = 'deal_commission_vat';
    case DEAL_COMMISSION_VAT_SUM = 'deal_commission_vat_sum';
    case DEAL_COMMISSION_PRICE = 'deal_commission_price';
    case CONTRACT_NUMBER = 'contract_number';
    case CONTRACT_DATE = 'contract_date';
    case CONTRACT_DATE_FULL_TEXT = 'contract_date_full_text';
    case INVOICE_NUMBER = 'invoice_number';
    case INVOICE_DATE = 'invoice_date';
    case INVOICE_DATE_FULL_TEXT = 'invoice_date_full_text';
}
