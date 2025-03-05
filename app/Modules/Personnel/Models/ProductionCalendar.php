<?php

namespace App\Modules\Personnel\Models;

use App\Modules\Personnel\Enums\ProductionCalendarType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string                 $id
 * @property Carbon                 $date      Дата
 * @property ProductionCalendarType $type      Тип: выходной или предпраздничный день
 * @property string|null            $title     Наименование
 */
class ProductionCalendar extends Model
{
    use HasUuids;

    protected $table = 'personnel_production_calendar';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => ProductionCalendarType::class,
        'date' => 'datetime:Y-m-d',
    ];
}
