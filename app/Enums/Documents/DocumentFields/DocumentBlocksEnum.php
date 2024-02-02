<?php

namespace App\Enums\Documents\DocumentFields;

use MyCLabs\Enum\Enum;

/**
 * Блоки документов
 *
 * Class DocumentBlocksEnum
 *
 * @package App\Enums\Documents\DocumentFields
 */
class DocumentBlocksEnum extends Enum
{
    public const PRINCIPAL_TYPE_UL = 'entity_type_ul';
    public const PRINCIPAL_TYPE_IP = 'entity_type_ip';
    public const LICENSES_BLOCK = 'licenses_block';
    public const AGENT_RELEASED_BIDS = 'agent_released_bids';

    protected static array $options = [
        self::PRINCIPAL_TYPE_UL => [
            'title' => 'Блок с данными клиента, если клиент - юридическое лицо. Для ИП блок будет скрыт',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::PRINCIPAL_TYPE_IP => [
            'title' => 'Блок с данными клиента, если клиент - ИП. Для ЮЛ блок будет скрыт',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
        ],
        self::LICENSES_BLOCK => [
            'title' => 'Блок с данными о лицензиях клиента',
            'section' => DocumentFieldSectionsEnum::PRINCIPAL,
            'fields' => [
                DocumentBlockFieldsEnum::INDEX,
                DocumentBlockFieldsEnum::LICENSE_NUMBER,
                DocumentBlockFieldsEnum::LICENSE_ACTIVITY,
                DocumentBlockFieldsEnum::LICENSE_DATE,
                DocumentBlockFieldsEnum::LICENSE_DATE_END,
                DocumentBlockFieldsEnum::LICENSE_ISSUER,
                DocumentBlockFieldsEnum::LICENSE_SERVICES,
            ],
        ],
        self::AGENT_RELEASED_BIDS => [
            'title' => 'Блок с данными о выданных заявках агента',
            'section' => DocumentFieldSectionsEnum::AGENT,
            'fields' => [
                DocumentBlockFieldsEnum::INDEX,
            ],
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
