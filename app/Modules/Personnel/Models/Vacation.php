<?php

namespace App\Modules\Personnel\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $user_id    Пользователь
 * @property Carbon $date       Дата
 */
class Vacation extends Model
{
    use HasUuids;

    protected $table = 'personnel_vacations';

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
    ];
}
