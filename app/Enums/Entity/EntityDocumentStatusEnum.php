<?php

namespace App\Enums\Entity;

use MyCLabs\Enum\Enum;

/**
 * Статусы документов клиента
 *
 * Class EntityDocumentStatusEnum
 *
 * @method static EntityDocumentStatusEnum CREATED()    Документ создан
 * @method static EntityDocumentStatusEnum VERIFIED()   Документ верифицирован банком
 *
 * @package App\Enums
 */
class EntityDocumentStatusEnum extends Enum
{
    /** @var int Документ создан */
    private const CREATED = 0;
    
    /** @var int Документ верифицирован банком */
    private const VERIFIED = 1;
}
