<?php

namespace App\Modules\History\Repository;

use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use Illuminate\Support\Collection;

class HistoryRepository
{
    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function getByDeal(CrmDeal $deal): Collection
    {
        $events = $deal->events
            ->merge($deal->commission->events ?? new Collection())
            ->merge($deal->company->events ?? new Collection())
            ->merge($deal->company->entity->events ?? new Collection())
            ->merge($deal->comments()->with(['user', 'files'])->get() ?? new Collection());

        $tasks = $deal->tasks()->with(['responsibleUser', 'type'])->get();

        $tasksHistory = new Collection();
        /** @var Task $task */
        foreach ($tasks as $task) {
            $tasksHistory = $tasksHistory->merge($task->logs()->with(['task', 'user'])->get());
        }
        $events = $events->merge($tasksHistory);

        // Заявки и статусы заявок
        foreach ($deal->bids as $bid) {
            $events = $events->merge($bid->events);
            foreach ($bid->statuses as $status) {
                $events = $events->merge($status->events);
            }
        }

        return $this->sort($events);
    }

    /**
     * @param CrmCompany $company
     *
     * @return Collection
     */
    public function getByCompany(CrmCompany $company): Collection
    {
        $events = $company->events
            ->merge($company->entity->events)
            ->merge($company->comments()->with(['user', 'files'])->get());

        foreach ($company->deals as $deal) {
            $events = $events->merge($this->getByDeal($deal));
        }

        $tasks = $company->tasks()->with(['responsibleUser', 'type'])->get();

        $tasksHistory = new Collection();
        /** @var Task $task */
        foreach ($tasks as $task) {
            $tasksHistory = $tasksHistory->merge($task->logs()->with(['task', 'user'])->get());
        }
        $events = $events->merge($tasksHistory);

        return $this->sort($events);
    }

    /**
     * @param Task $task
     *
     * @return Collection
     */
    public function getByTask(Task $task): Collection
    {
        $events = $task->comments()->with(['user', 'files'])->get()
            ->merge($task->logs()->with('user')->get());
        return $this->sort($events);
    }

    private function sort(Collection $events)
    {
        return $events->sort(function ($a, $b) {
            if ($a->created_at->equalTo($b->created_at)) {
                if ($a instanceof TaskLog) {
                    return ($a->type && $b->type)
                        ? ($a->type->getPriority() > $b->type->getPriority() ? 1 : -1)
                        : 0;
                }
                return 0;
            }
            return $a->created_at->isAfter($b->created_at) ? 1 : -1;
        });
    }
}
