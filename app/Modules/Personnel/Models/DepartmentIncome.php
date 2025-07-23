<?php

namespace App\Modules\Personnel\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string     $id
 * @property string     $department_id           Отдел
 * @property Carbon     $from                    Дата начала периода
 * @property Carbon     $to                      Дата окончания периода
 * @property float|null $income_plan             Планируемый доход
 * @property float|null $income                  Фактический доход
 */
class DepartmentIncome extends Model
{
    use HasUuids;

    protected $table = 'personnel_department_income';

    protected $guarded = ['id'];

    protected $casts = [
        'from' => 'datetime:Y-m-d',
        'to' => 'datetime:Y-m-d',
        'income_plan' => 'float',
    ];
}
