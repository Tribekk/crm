<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id                     ИД подразделения
 * @property string $title                  Наименование подразделения
 * @property bool   $is_manager             Признак: менеджер
 * @property bool   $is_analyst             Признак: аналитик
 * @property bool   $is_curator             Признак: куратор
 */
class Position extends Model
{
    use HasUuids;
}
