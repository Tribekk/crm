<?php

declare(strict_types=1);

namespace Modules\DocumentGenerator\CrmDeal\Enum;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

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
    case ORGANIZATION_ADDRESS_TEXT = 'organization_address_text';
    case ORGANIZATION_INN = 'organization_inn';
    case ORGANIZATION_KPP = 'organization_kpp';
    case ORGANIZATION_KPP_TEXT = 'organization_kpp_text';
    case ORGANIZATION_OGRN = 'organization_ogrn';
    case ORGANIZATION_OGRN_TEXT = 'organization_ogrn_text';
    case ORGANIZATION_DIRECTOR_POWER_DOCUMENT = 'organization_director_power_document';
    case ORGANIZATION_DIRECTOR_POWER_DOCUMENT_ROD = 'organization_director_power_document_rod';
    case ORGANIZATION_DIRECTOR_POSITION = 'organization_director_position';
    case ORGANIZATION_DIRECTOR_POSITION_ROD = 'organization_director_position_rod';
    case ORGANIZATION_DIRECTOR_FIO = 'organization_director_fio';
    case ORGANIZATION_DIRECTOR_FIO_ROD = 'organization_director_fio_rod';
    case ORGANIZATION_DIRECTOR_SHORT_FIO = 'organization_director_short_fio';
    case ORGANIZATION_DIRECTOR_ROD_TEXT = 'organization_director_rod_text';
    case ORGANIZATION_SIGNER = 'organization_signer';
    case ORGANIZATION_ACCOUNTANT_FIO = 'organization_accountant_fio';
    case ORGANIZATION_ACCOUNTANT_SHORT_FIO = 'organization_accountant_short_fio';
    case ORGANIZATION_EMAIL = 'organization_email';
    case ORGANIZATION_PHONE = 'organization_phone';
    case ORGANIZATION_BANK_BIK = 'organization_bank_bik';
    case ORGANIZATION_BANK_NAME = 'organization_bank_name';
    case ORGANIZATION_BANK_ACCOUNT_NUMBER = 'organization_bank_account_number';
    case ORGANIZATION_BANK_CORRESPONDENT_ACCOUNT = 'organization_bank_correspondent_account';

    case CLIENT_FULL_NAME = 'client_full_name';
    case CLIENT_SHORT_NAME = 'client_short_name';
    case CLIENT_ADDRESS = 'client_address';
    case CLIENT_INN = 'client_inn';
    case CLIENT_KPP = 'client_kpp';
    case CLIENT_OGRN = 'client_ogrn';
    case CLIENT_DIRECTOR_POWER_DOCUMENT = 'client_director_power_document';
    case CLIENT_DIRECTOR_POWER_DOCUMENT_ROD = 'client_director_power_document_rod';
    case CLIENT_DIRECTOR_POSITION = 'client_director_position';
    case CLIENT_DIRECTOR_POSITION_ROD = 'client_director_position_rod';
    case CLIENT_DIRECTOR_FIO = 'client_director_fio';
    case CLIENT_DIRECTOR_FIO_ROD = 'client_director_fio_rod';
    case CLIENT_DIRECTOR_SHORT_FIO = 'client_director_short_fio';
    case CLIENT_EMAIL = 'client_email';
    case CLIENT_PHONE = 'client_phone';
    case CLIENT_BANK_BIK = 'client_bank_bik';
    case CLIENT_BANK_NAME = 'client_bank_name';
    case CLIENT_BANK_ACCOUNT_NUMBER = 'client_bank_account_number';
    case CLIENT_BANK_CORRESPONDENT_ACCOUNT = 'client_bank_correspondent_account';
    case CUSTOMER_FULL_NAME = 'customer_full_name';
    case CUSTOMER_SHORT_NAME = 'customer_short_name';
    case CUSTOMER_ADDRESS = 'customer_address';
    case CUSTOMER_INN = 'customer_inn';
    case CUSTOMER_KPP = 'customer_kpp';
    case CUSTOMER_OGRN = 'customer_ogrn';

    case CUSTOMER_DIRECTOR_POWER_DOCUMENT = 'customer_director_power_document';
    case CUSTOMER_DIRECTOR_POWER_DOCUMENT_ROD = 'customer_director_power_document_rod';
    case CUSTOMER_DIRECTOR_POSITION = 'customer_director_position';
    case CUSTOMER_DIRECTOR_POSITION_ROD = 'customer_director_position_rod';
    case CUSTOMER_DIRECTOR_FIO = 'customer_director_fio';
    case CUSTOMER_DIRECTOR_FIO_ROD = 'customer_director_fio_rod';
    case CUSTOMER_DIRECTOR_SHORT_FIO = 'customer_director_short_fio';
    case CUSTOMER_EMAIL = 'customer_email';
    case CUSTOMER_PHONE = 'customer_phone';
    case CUSTOMER_BANK_BIK = 'customer_bank_bik';
    case CUSTOMER_BANK_NAME = 'customer_bank_name';
    case CUSTOMER_BANK_ACCOUNT_NUMBER = 'customer_bank_account_number';
    case CUSTOMER_BANK_CORRESPONDENT_ACCOUNT = 'customer_bank_correspondent_account';
    case DEAL_COMMISSION_BUDGET = 'deal_commission_budget';
    case DEAL_COMMISSION_BUDGET_TEXT = 'deal_commission_budget_text';
    case DEAL_COMMISSION_VAT = 'deal_commission_vat';
    case DEAL_COMMISSION_VAT_SUM = 'deal_commission_vat_sum';
    case DEAL_COMMISSION_VAT_SUM_TEXT = 'deal_commission_vat_sum_text';
    case DEAL_COMMISSION_PRICE = 'deal_commission_price';
    case EXEC_SUM = 'exec_sum';
    case EXEC_SUM_TEXT = 'exec_sum_text';
    case WARRANTY_END_DATE = 'warranty_end_date';
    case PROCUREMENT_OBJECT = 'procurement_object';
    case PURCHASE_NUMBER = 'purchase_number';
    case BENEFICIARY_FULL_NAME = 'beneficiary_full_name';
    case BENEFICIARY_SHORT_NAME = 'beneficiary_short_name';
    case ISSUED_CHANNEL = 'issued_channel';
    case PRODUCT_TYPE = 'product_type';
    case CONTRACT_NUMBER = 'contract_number';
    case CONTRACT_DATE = 'contract_date';
    case CONTRACT_DATE_FULL_TEXT = 'contract_date_full_text';
    case INVOICE_NUMBER = 'invoice_number';
    case INVOICE_DATE = 'invoice_date';
    case INVOICE_DATE_FULL_TEXT = 'invoice_date_full_text';
    case ACT_NUMBER = 'act_number';
    case ACT_DATE = 'act_date';
    case ACCOUNT_NUMBER = 'account_number';
    case ACCOUNT_DATE = 'account_date';
}
