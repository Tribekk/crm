<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string       $id
 * @property string       $task_id    Идентификатор задачи
 * @property integer|null $time_spent Затраченное время всего, сек.
 * @property integer|null $working    В рабочее время, сек.
 * @property integer|null $out        Вне рабочее время, сек.
 * @property integer|null $free       В выходные и праздничные дни, сек.
 * @property integer|null $counted    Засчитанное время, сек.
 *
 * @property-read User    $user
 *
 */
class TaskTime extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $guarded = ['id'];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
