<?php

namespace App\Modules\Tasks\Repository;

use App\Models\Task;
use App\Repository\RawAbstract;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskRawRepository extends RawAbstract
{
    public function find(string $id): object
    {
        return $this->getQuery()
            ->select(
                [
                    'tasks.id',
                    'tasks.title',
                    'tasks.message',
                    'tasks.status',
                    'tasks.created_at as createdAt',
                    'tasks.planned_date as plannedDate',
                    'tasks.finish_date as finishDate',
                    'tasks.start_date as startDate',

                    'tasks.taskable_id as target.id',

                    'authors.id as author.id',
                    'authors.fio as author.fio',

                    'responsible_users.id as responsibleUser.id',
                    'responsible_users.fio as responsibleUser.fio',

                    'task_types.id as type.id',
                    'task_types.title as type.title',
                ],
            )
            ->join('users as authors', 'authors.id', '=', 'tasks.author_id')
            ->join('users as responsible_users', 'responsible_users.id', '=', 'tasks.responsible_id')
            ->join('task_types as task_types', 'task_types.id', '=', 'tasks.type_id')
            ->where('tasks.id', $id)
            ->first() ?? throw (new ModelNotFoundException())->setModel(Task::class);
    }

    protected function getTable(): string
    {
        return 'tasks';
    }
}
