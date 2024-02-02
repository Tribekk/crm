<?php

namespace App\Enums\Documents\DocumentFields;

use MyCLabs\Enum\Enum;

/**
 * Переменный внутри блоков
 *
 * Class DocumentBlockFieldsEnum
 *
 * @package App\Enums\Documents\DocumentFields
 */
class DocumentBlockFieldsEnum extends Enum
{
    public const INDEX = 'index';
    public const LICENSE_NUMBER = 'license_number';
    public const LICENSE_ACTIVITY = 'license_activity';
    public const LICENSE_DATE = 'license_date';
    public const LICENSE_ISSUER = 'license_issuer';
    public const LICENSE_DATE_END = 'license_date_end';
    public const LICENSE_SERVICES = 'license_services';
    public const PRINCIPAL_FULL_NAME = 'principal_full_name';
    public const PRINCIPAL_INN = 'principal_inn';
    public const NUMBER_REQUEST = 'number_request';
    public const BG_TYPE_TITLE = 'bg_type_title';
    public const EXEC_SUM = 'exec_sum';
    public const BANK = 'bank';
    public const BANK_COMMISSION = 'bank_commission';
    public const TARIFF_VALUE = 'tariff_value';
    public const FINAL_REWARD = 'final_reward';
    public const FINAL_REWARD_PERCENT = 'final_reward_percent';
    public const FINAL_COMMISSION = 'final_commission';
    public const RELEASE_DATE = 'release_date';

    protected static array $options = [
        self::INDEX => [
            'title' => 'Номер п/п',
        ],
        self::LICENSE_NUMBER => [
            'title' => 'Номер лицензии',
        ],
        self::LICENSE_ACTIVITY => [
            'title' => 'Вид деятельности',
        ],
        self::LICENSE_DATE => [
            'title' => 'Дата начала действия лицензии',
        ],
        self::LICENSE_ISSUER => [
            'title' => 'Орган, выдавший лицензию',
        ],
        self::LICENSE_DATE_END => [
            'title' => 'Дата окончания действия лицензии',
        ],
        self::PRINCIPAL_FULL_NAME => [
            'title' => 'Полное наименование клиента',
        ],
        self::PRINCIPAL_INN => [
            'title' => 'ИНН клиента',
        ],
        self::NUMBER_REQUEST => [
            'title' => 'Номер заявки',
        ],
        self::BG_TYPE_TITLE => [
            'title' => 'Тип заявки',
        ],
        self::EXEC_SUM => [
            'title' => 'Сумма заявки',
        ],
        self::BANK => [
            'title' => 'Банк',
        ],
        self::BANK_COMMISSION => [
            'title' => 'Комиссия банка, руб.',
        ],
        self::TARIFF_VALUE => [
            'title' => 'Ставка банка, %и',
        ],
        self::FINAL_REWARD => [
            'title' => 'КВ агента, руб.',
        ],
        self::FINAL_REWARD_PERCENT => [
            'title' => 'КВ агента, %',
        ],
        self::FINAL_COMMISSION => [
            'title' => 'Комиссия по заявке, руб.',
        ],
        self::RELEASE_DATE => [
            'title' => 'Дата выпуска',
        ],
    ];

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return self::$options[$this->getValue()]['title'] ?? $this->getValue();
    }
}
