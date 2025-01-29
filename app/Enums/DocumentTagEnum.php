<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static DocumentTagEnum ADDITIONAL()
 * @method static DocumentTagEnum IS_ORIGINAL() - Является ли документ оригинальным.
 *                                                           Добавлен для предотвращения перезаписи вручную загруженной анкеты, анкетой из модуль банка.
 *                                                           Выставляется при ручной загрузке документа в разделе документов анкеты
 */
class DocumentTagEnum extends Enum
{
    public const ADDITIONAL = 'ADDITIONAL';
    public const IS_ORIGINAL = 'IS_ORIGINAL';
}
