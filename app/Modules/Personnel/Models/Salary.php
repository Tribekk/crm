<?php

namespace App\Modules\Personnel\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string      $id
 * @property string      $user_id                 Пользователь
 * @property Carbon      $period                  Период
 * @property float|null  $salary                  Зарплата
 * @property float|null  $advance                 Аванс
 * @property Carbon|null $advance_paid_for        Дата выплаты аванса
 * @property float|null  $official_salary         Официальная зарплата
 * @property float|null  $balance                 Остаток
 * @property float|null  $paid                    Выплачено
 * @property Carbon|null $paid_for                Дата выплаты
 */
class Salary extends Model
{
    use HasUuids;

    protected $table = 'personnel_salary';

    protected $guarded = ['id'];

    protected $casts = [
        'period' => 'datetime:Y-m-d',
        'advance_paid_for' => 'datetime:Y-m-d',
        'paid_for' => 'datetime:Y-m-d',
    ];
}
