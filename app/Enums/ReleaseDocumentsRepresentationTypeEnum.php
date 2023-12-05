<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static ReleaseDocumentsRepresentationTypeEnum NULL() - Не выбрано
 * @method static ReleaseDocumentsRepresentationTypeEnum DIGITAL() - Электронно
 * @method static ReleaseDocumentsRepresentationTypeEnum PAPER() - На бумаге
 */
class ReleaseDocumentsRepresentationTypeEnum extends Enum
{
    public const NULL = null;
    public const DIGITAL = 'DIGITAL';
    public const PAPER = 'PAPER';
}
