<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int              $id
 * @property string           $subjectable_type
 * @property int              $subjectable_id
 * @property Carbon           $remind_datetime   - Дата и время напоминания
 * @property int              $to_user_id        - Получатель
 * @property string           $message           - Сообщение/Описание
 * @property boolean          $done              - Исполнено
 *
 * @property-read SellingTask $subjectable       - Привязка к задаче
 */
class Reminders extends Model
{
    public $timestamps = false;
    /**
     * @var string[]
     */
    protected $guarded = [
        'id',
    ];

    /**
     * @return MorphTo
     */
    public function subjectable(): MorphTo
    {
        return $this->morphTo();
    }
}
