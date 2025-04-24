<?php

namespace App\Modules\Personnel\Models;

use App\Modules\Personnel\Enums\SalaryType;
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
 * @property SalaryType  $type                    Тип зарплаты: выработка или фиксированный оклад
 * @property float|null  $income                  Принесенный доход нарастающим итогом
 */
class Salary extends Model
{
    use HasUuids;

    protected $table = 'personnel_salary';

    protected $guarded = ['id'];

    protected $casts = [
        'period' => 'datetime:Y-m-d',
        'salary' => 'float',
        'advance' => 'float',
        'advance_paid_for' => 'datetime:Y-m-d',
        'official_salary' => 'float',
        'balance' => 'float',
        'paid' => 'float',
        'paid_for' => 'datetime:Y-m-d',
        'type' => SalaryType::class,
        'income' => 'float'
    ];
}
