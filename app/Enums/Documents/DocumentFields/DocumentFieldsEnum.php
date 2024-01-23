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
