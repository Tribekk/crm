<?php

namespace App\Modules\Personnel\Models;

use App\Modules\Personnel\Enums\TimeSheetType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string        $id
 * @property string        $user_id    Пользователь
 * @property Carbon        $date       Дата
 * @property TimeSheetType $type       Тип
 * @property int|null      $hours      Количество рабочих часов
 */
class TimeSheet extends Model
{
    use HasUuids;

    protected $table = 'personnel_timesheet';

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
        'type' => TimeSheetType::class,
    ];
}
