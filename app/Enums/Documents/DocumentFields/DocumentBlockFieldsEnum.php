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
        self::LICENSE_SERVICES => [
            'title' => 'Виды деятельности',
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
