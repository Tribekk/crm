<?php

namespace App\Enums\Bid\Documents;

enum DocumentTypeEnum: string
{
    case PASSPORT = 'PASSPORT';
    case MIGRATION = 'MIGRATION';
    case RESIDENCE = 'RESIDENCE';
    case TEMPORARY = 'TEMPORARY';
    case OTHER = 'OTHER';

    /**
     * @return int
     */
    public function getCode(): int
    {
        return match ($this) {
            self::PASSPORT => 21,
            self::MIGRATION => 62,
            self::RESIDENCE => 12,
            self::TEMPORARY => 14,
            self::OTHER => 91,
        };
    }

    public function getTitle(): string
    {
        return match ($this) {
            self::PASSPORT => 'Паспорт',
            self::MIGRATION => 'Миграционная карта',
            self::RESIDENCE => 'Вид на жительство',
            self::TEMPORARY => 'Временное разрешение',
            self::OTHER => 'Иной документ',
        };
    }

}
