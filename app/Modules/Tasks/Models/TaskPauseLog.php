<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use Carbon\Carbon;

/**
 * @property string   $id
 * @property string   $user_id
 * @property string   $task_id
 * @property Carbon   $started_at  Дата и время постановки на паузу
 * @property ?Carbon  $finished_at Дата и время снятия с паузы
 *
 * @property-read User $user
 * @property-read Task $task
 */
class TaskPauseLog extends TaskActionLog
{
}
