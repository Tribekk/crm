<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use Carbon\Carbon;

/**
 * @property string   $id
 * @property string   $user_id
 * @property string   $task_id
 * @property Carbon   $started_at  Дата и время начала рабочей сессии по задаче
 * @property ?Carbon  $finished_at Дата и время окончания рабочей сессии по задаче
 *
 * @property-read User $user
 * @property-read Task $task
 */
class TaskWorkLog extends TaskActionLog
{

}
