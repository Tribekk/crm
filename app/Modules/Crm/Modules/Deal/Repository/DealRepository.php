<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAccountingDocument;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Service\EstimateParser;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DealRepository extends BaseAbstract
{
    public function __construct(CrmDeal $deal)
    {
        parent::__construct($deal);
    }

    public function deleteById(string $id): bool
    {
        CrmDealCommission::where('deal_id', $id)->delete();
        CrmDealAccountingDocument::where('crm_deal_id', $id)->delete();
        return parent::deleteById($id);
    }

    /**
     * Список годов, за которые были созданы сделки
     *
     * @return Collection
     */
    public function getGroupByYear(): Collection
    {
        return collect(DB::select("SELECT TO_CHAR(crm_deals.created_at, 'YYYY') as year FROM crm_deals GROUP BY TO_CHAR(crm_deals.created_at, 'YYYY')"));
    }

    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function getRelated(CrmDeal $deal): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder = $builder->whereHas('company', function (Builder $query) use ($deal) {
            $query->where('id', $deal->company_id);
        });
        $builder->whereNot('id', $deal->id);
        return $builder->orderBy('created_at')->get();
    }

    /**
     * @param string $agentId
     *
     * @return Collection
     */
    public function getByAgent(string $agentId): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder = $builder->whereHas('dealAgents', function (Builder $query) use ($agentId) {
            $query->where('agent_id', $agentId);
        });
        return $builder->get();
    }

    /**
     * @param string $companyId
     *
     * @return Collection
     */
    public function getByCompany(string $companyId): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder->where('company_id', $companyId);
        return $builder->get();
    }

    /**
     * @param string $agentId
     *
     * @return Collection
     */
    public function getPaidByAgent(string $agentId): Collection
    {
        $builder = $this->getQuery()->with(['company', 'responsibleUser', 'commission', 'tasks']);
        $builder->whereHas('dealAgents', function (Builder $query) use ($agentId) {
            $query->where('agent_id', $agentId);
        });
        $builder->whereHas('state', function (Builder $query) use ($agentId) {
            $query->where('name', 'PAID');
        });
        return $builder->get();
    }

    public function changeState(ChangeStateDto $dto): void
    {
        $this->performUpdate($dto, $dto->getId());
    }

    public function getHistory(CrmDeal $deal): Collection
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

        return $events->sort(function ($a, $b) {
            if ($a->created_at->equalTo($b->created_at)) {
                if ($a instanceof TaskLog) {
                    return $a->type->getPriority() > $b->type->getPriority() ? 1 : -1;
                }
                return 0;
            }
            return $a->created_at->isAfter($b->created_at) ? 1 : -1;
        });
    }

    /**
     * Статистика по сделке
     *
     * @param CrmDeal $deal
     *
     * @return array
     */
    public function getStatistics(CrmDeal $deal): array
    {
        $timeSpentInSecondsResult = DB::select("SELECT
                task_times.counted AS counted,
                task_times.time_spent AS time_spent
                FROM tasks
                LEFT JOIN task_times ON task_times.task_id = tasks.id
                WHERE taskable_type = ? AND taskable_id = ?", [CrmDeal::class, $deal->id]);
        return [
            'dayInWork' => $deal->created_at->diffInDays(($deal->paid_for ? $deal->paid_for : Carbon::now())),
            'numberOfNotes' => $deal->comments()->count(),
            'timeSpent' => (new EstimateParser())->toString((float)($timeSpentInSecondsResult[0]->time_spent ?? 0)),
            'countedTimeSpent' => (new EstimateParser())->toString((float)($timeSpentInSecondsResult[0]->counted ?? 0))
        ];
    }

    /**
     * @param Carbon $from
     * @param string $phone
     *
     * Найти все сделки, созданные после $from, которые имеют источник "Вход",
     * где менеджер - Анастасия Саморукова, и для которых есть телефон $phone
     *
     * @return array
     */
    public function getDealsByWPRequest(Carbon $from, string $phone): array
    {
        $query = "SELECT crm_deals.id as id FROM crm_deals
            JOIN contacts ON contacts.contactable_type = 'App\Modules\Crm\Models\CrmDeal' AND contacts.contactable_id = crm_deals.id
            WHERE crm_deals.created_at >= ?
                -- AND responsible_user_id = '019482c0-bcb4-7395-b94d-f18ae5270212'
                AND contacts.phone = ?
                AND crm_deals.source_type = 'ENTRY'";
        Log::debug("[getDealsByWPRequest]\r\nSELECT crm_deals.id as id FROM crm_deals
            JOIN contacts ON contacts.contactable_type = 'App\Modules\Crm\Models\CrmDeal' AND contacts.contactable_id = crm_deals.id
            WHERE crm_deals.created_at >= " . $from->format('Y-m-d H:i:s') . "
                AND contacts.phone = '{$phone}'
                AND crm_deals.source_type = 'ENTRY'" . PHP_EOL);
        return DB::select($query, [
            $from->format('Y-m-d H:i:s'),
            $phone
        ]);
    }
}
