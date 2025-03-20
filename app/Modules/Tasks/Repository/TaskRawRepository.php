<?php

namespace App\Modules\Tasks\Repository;

use App\Modules\Tasks\Models\Task;
use App\Repository\RawAbstract;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskRawRepository extends RawAbstract
{
    public function find(string $id): object
    {
        return $this->getQuery()
            ->selectRaw(
                '
                    tasks.id,
                    tasks.title,
                    tasks.message,
                    tasks.status,
                    tasks.created_at as "createdAt",
                    tasks.planned_date as "plannedDate",
                    tasks.planned_start_date as "plannedStartDate",
                    tasks.start_date as "startDate",
                    tasks.planned_finish_date as "plannedFinishDate",
                    tasks.finish_date as "finishDate",
                    tasks.responsible_date as "responsibleDate",
                    tasks.estimate_in_minutes as "estimateInMinutes",
                    tasks.has_error as "hasError",
                    tasks.is_urgency as "isUrgency",
                    tasks.user_chain as "userChain",
                    tasks.taskable_id as "target.id",
                    tasks.taskable_type as "target.type",
                    authors.id as "author.id",
                    authors.fio as "author.fio",
                    responsible_users.id as "responsibleUser.id",
                    responsible_users.fio as "responsibleUser.fio",
                    curator_users.id as "curatorUser.id",
                    curator_users.fio as "curatorUser.fio",
                    task_types.id as "type.id",
                    task_types.title as "type.title",
                    (
                        SELECT SUM(EXTRACT(EPOCH FROM(
                            (CASE WHEN task_work_logs.finished_at IS NULL THEN now() ELSE task_work_logs.finished_at END)
                            - task_work_logs.started_at
                        ))) FROM task_work_logs WHERE task_work_logs.task_id = tasks.id
                    ) AS "timeSpentInSeconds",
                    (
                        SELECT SUM(EXTRACT(EPOCH FROM(
                            (CASE WHEN task_pause_logs.finished_at IS NULL THEN now() ELSE task_pause_logs.finished_at END)
                            - task_pause_logs.started_at
                        ))) FROM task_pause_logs WHERE task_pause_logs.task_id = tasks.id
                    ) AS "pauseInSeconds",
                    task_times.counted AS "countedTimeSpentInSeconds"
                '
            )
            ->join('users as authors', 'authors.id', '=', 'tasks.author_id')
            ->join('users as responsible_users', 'responsible_users.id', '=', 'tasks.responsible_id')
            ->leftJoin('users as curator_users', 'curator_users.id', '=', 'tasks.responsible_curator_id')
            ->join('task_types as task_types', 'task_types.id', '=', 'tasks.type_id')
            ->leftJoin('task_times', 'task_times.task_id', '=', 'tasks.id')
            ->leftJoin('crm_deals', 'crm_deals.id', '=', 'tasks.taskable_id')
            ->leftJoin('crm_companies', 'crm_companies.id', '=', 'tasks.taskable_id')
            ->leftJoin('entities', 'entities.id', '=', 'crm_companies.entity_id')
            ->where('tasks.id', $id)
            ->first() ?? throw (new ModelNotFoundException())->setModel(Task::class);
    }

    protected function getTable(): string
    {
        return 'tasks';
    }
}
