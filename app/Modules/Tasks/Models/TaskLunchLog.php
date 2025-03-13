<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use Carbon\Carbon;

/**
 * @property string    $id
 * @property string    $user_id
 * @property string    $task_id
 * @property Carbon    $started_at  Дата и время ухода на обед
 * @property ?Carbon   $finished_at Дата и время возвращения с обеда
 *
 * @property-read User $user
 * @property-read Task $task
 */
class TaskLunchLog extends TaskActionLog
{

}
