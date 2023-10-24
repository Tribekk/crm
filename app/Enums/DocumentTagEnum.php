<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static \App\Enums\DocumentTagEnum ADDITIONAL()
 * @method static \App\Enums\DocumentTagEnum IS_ORIGINAL() - Является ли документ оригинальным.
 *                                                           Добавлен для предотвращения перезаписи вручную загруженной анкеты, анкетой из модуль банка.
 *                                                           Выставляется при ручной загрузке документа в разделе документов анкеты
 */
class DocumentTagEnum extends Enum
{
    public const ADDITIONAL = 'ADDITIONAL';
    public const IS_ORIGINAL = 'IS_ORIGINAL';
}
