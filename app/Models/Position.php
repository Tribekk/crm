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
 * @property bool   $is_analyst_bo          Признак: аналитик БО
 * @property bool   $is_curator_bo          Признак: куратор БО
 */
class Position extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'is_manager',
        'is_analyst',
        'is_curator',
        'is_analyst_bo',
        'is_curator_bo',
    ];
}
