<?php

namespace App\Http\Middleware;

use App\Http\ApiResponse;
use App\Models\User;
use App\Modules\Tasks\Models\Task;
use Closure;
use Illuminate\Http\Request;

class AccessToTask
{
    /**
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check()) {
            return ApiResponse::forbidden();
        }
        /** @var User $user */
        $user = auth()->user();
        if ($user->hasAnyPermission('task.accessOnlyMy')) {
            $taskId = $request->route('task');
            /** @var Task $task */
            $task = Task::find($taskId);
            if ($task->responsible_id !== $user->id) {
                return ApiResponse::forbidden();
            }
        }
        return $next($request);
    }
}
