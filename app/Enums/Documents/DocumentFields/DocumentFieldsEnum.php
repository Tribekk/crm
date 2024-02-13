<?php

namespace App\Enums\Documents\DocumentFields;

use MyCLabs\Enum\Enum;

/**
 * Переменные документов
 *
 * Class DocumentFieldsEnum
 *
 * @package App\Enums\Documents\DocumentFields
 */
class DocumentFieldsEnum extends Enum
{
    public const CURRENT_DATE = 'current_date';
    public const CURRENT_DATE_FULL_TEXT = 'current_date_full_text';
    public const CURRENT_MONTH_FULL_TEXT = 'current_month_full_text';
    public const PRINCIPAL_FULL_NAME = 'principal_full_name';
    public const PRINCIPAL_FULL_NAME_DAT = 'principal_full_name_dat';
    public const PRINCIPAL_SHORT_NAME = 'principal_short_name';
    public const PRINCIPAL_BANK_ACCOUNT_NUMBER = 'principal_bank_account_number';
    public const PRINCIPAL_BANK_BIK = 'principal_bank_bik';
    public const PRINCIPAL_BANK_NAME = 'principal_bank_name';
    public const PRINCIPAL_BANK_CORRESPONDENT_ACCOUNT = 'principal_bank_correspondent_account';
    public const DATE_FROM = 'date_from';
    public const DATE_TO = 'date_to';
    public const AGENT_FIO = 'agent_fio';
    public const TOTAL_BID_COUNT = 'total_bid_count';
    public const TOTAL_EXEC_SUM = 'total_exec_sum';
    public const TOTAL_BANK_COMMISSION = 'total_bank_commission';
    public const TOTAL_REWARD_VALUE = 'total_reward_value';
    public const TOTAL_REWARD_VALUE_TEXT = 'total_reward_value_text';
    public const TOTAL_FINAL_COMMISSION = 'total_final_commission';
    public const TAX_NDS_LABEL = 'tax_nds_label';
    public const TAX_NDS = 'tax_nds';
    public const TAX_NDS_TEXT = 'tax_nds_text';

    protected static array $options = [
        self::CURRENT_DATE => [
            'title' => 'Текущая дата в формате 25.09.1990',
            'section' => DocumentFieldSectionsEnum::COMMON,
        ],
        self::CURRENT_DATE_FULL_TEXT => [
            'title' => 'Текущая дата в формате «25» сентября 1990г.',
            'section' => DocumentFieldSectionsEnum::COMMON,
        ],
        self::CURRENT_MONTH_FULL_TEXT => [
            'title' => 'Текущая дата в формате «___» сентября 1990г.',
            'section' => DocumentFieldSectionsEnum::COMMON,
        ],
        self::PRINCIPAL_FULL_NAME => [
            'title' => 'Полное наименование клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_FULL_NAME_DAT => [
            'title' => 'Полное наименование клиента в дательном падеже',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_SHORT_NAME => [
            'title' => 'Краткое наименование клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_BANK_ACCOUNT_NUMBER => [
            'title' => 'Расчетный счет клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_BANK_BIK => [
            'title' => 'БИК банка клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_BANK_NAME => [
            'title' => 'Наименование банка клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_BANK_CORRESPONDENT_ACCOUNT => [
            'title' => 'Корреспондентский счет в банке клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::DATE_FROM => [
            'title' => 'Дата, с',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::DATE_TO => [
            'title' => 'Дата, по',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::AGENT_FIO => [
            'title' => 'ФИО агента',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TOTAL_BID_COUNT => [
            'title' => 'Итого: количество заявок',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TOTAL_EXEC_SUM => [
            'title' => 'Итого: сумма заявок',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TOTAL_BANK_COMMISSION => [
            'title' => 'Итого: комиссия банка',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TOTAL_REWARD_VALUE => [
            'title' => 'Итого: КВ агента',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TOTAL_REWARD_VALUE_TEXT => [
            'title' => 'Итого: КВ агента (текстом)',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TOTAL_FINAL_COMMISSION => [
            'title' => 'Итого: комиссия по заявке',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TAX_NDS_LABEL => [
            'title' => 'Если не УСН, выведет "в т.ч. НДС 20% в размере", в противно случае выведет: "НДС не облагается в связи с применением упрощенной системы налогообложения"',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TAX_NDS => [
            'title' => 'Размер НДС',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
        self::TAX_NDS_TEXT => [
            'title' => 'Размер НДС (текстом)',
            'section' => DocumentFieldSectionsEnum::AGENT,
        ],
    ];

    /**
     * @return array
     */
    public static function getList(): array
    {
        $list = [];
        foreach (self::$options as $key => $item) {
            $list[] = array_merge($item, [
                'name' => $key,
            ]);
        }
        return $list;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return self::$options[$this->getValue()]['title'] ?? $this->getValue();
    }
}
