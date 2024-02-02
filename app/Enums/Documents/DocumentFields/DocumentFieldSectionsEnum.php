<?php

namespace App\Enums\Documents\DocumentFields;

use MyCLabs\Enum\Enum;

/**
 * Разделы переменных (условно, для документации)
 *
 * Class DocumentFieldSectionsEnum
 *
 * @package App\Enums\Documents\DocumentFields
 */
class DocumentFieldSectionsEnum extends Enum
{
    public const COMMON = 'common';
    public const PRINCIPAL = 'principal';
    public const AGENT = 'agent';

    protected static array $options = [
        self::COMMON => [
            'title' => 'Общие переменные',
        ],
        self::PRINCIPAL => [
            'title' => 'Данные об организации клиента',
        ],
        self::AGENT => [
            'title' => 'Документы агента',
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
