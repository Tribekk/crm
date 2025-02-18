<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property string $id                ID
 * @property string $user_id           Куратор пользователя
 * @property int    $year              Год
 * @property int    $month             Месяц
 * @property int    $value             Норматив
 *
 */
class UserProductionRate extends Authenticatable
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'year',
        'month',
        'value',
    ];
}
