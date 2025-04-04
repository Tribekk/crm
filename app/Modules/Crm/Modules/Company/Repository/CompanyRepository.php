<?php

namespace App\Modules\Crm\Modules\Company\Repository;

use App\Models\User;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use App\Modules\Tasks\Service\EstimateParser;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CompanyRepository extends BaseAbstract
{
    public function __construct(CrmCompany $company)
    {
        parent::__construct($company);
    }

    public function create(CompanyDto $dto): CrmCompany
    {
        $company = new CrmCompany();

        $company->entity_id = $dto->entity_id;
        $company->creator_user_id = $dto->user_id;

        return $this->update($company, $dto);
    }

    public function update(CrmCompany $company, CompanyDto $dto): CrmCompany
    {
        $company->inn = $dto->inn;
        $company->ogrn = $dto->ogrn;
        $company->responsible_user_id = $dto->responsible_user_id;
        $company->source_type = $dto->source_type;
        $company->source_channel = $company->source_type === DealSourceType::ENTRY
            ? $dto->source_channel
            : null;
        $company->source_agent_id = $company->source_type === DealSourceType::AGENTS
            ? $dto->source_agent_id
            : null;
        $company->source_agent_contact_id = ($company->source_type === DealSourceType::AGENTS && $company->source_agent_id)
            ? $dto->source_agent_contact_id
            : null;
        $company->save();

        return $company;
    }

    public function findBy(string $inn, string $ogrn): ?CrmCompany
    {
        /** @var CrmCompany $company */
        $company = $this->query->where('inn', $inn)->where('ogrn', $ogrn)->first();
        return $company;
    }

    /**
     * @param array $ids
     *
     * @return Collection<CrmCompany>
     */
    public function findByIds(array $ids): Collection
    {
        return $this->query->whereIn('id', $ids)->get();
    }

    public function searchByNameAndInn(string $query, int $limit = 10): Collection
    {
        return $this->query
            ->whereHas('entity', function (EloquentBuilder $builder) use ($query) {
                $builder->where('full_name', 'ilike', "%{$query}%");
                $builder->orWhere('short_name', 'ilike', "%{$query}%");
                $builder->orWhere('inn', $query);
            })
            ->limit($limit)
            ->get();
    }

    public function getHistory(CrmCompany $company): Collection
    {
        $events = $company->events
            ->merge($company->entity->events)
            ->merge($company->tasks()->with(['responsibleUser', 'type'])->get())
            ->merge($company->comments()->with(['user', 'files'])->get());

        return $events->sortBy('created_at');
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->query
            ->select([
                'crm_companies.*',
            ])
            ->join('entities', 'entities.id', '=', 'crm_companies.entity_id')
            ->with('entity');
    }

    public function paginateAllWithRelations(
        ?array $filter = [],
        ?array $sort = [],
        ?int   $page = null,
        ?int   $limit = null
    ): LengthAwarePaginator
    {
        $builder = $this->getAllWithRelationsBuilder();
        $this->access($builder, $filter);
        $this->filter($builder, $filter);
        $this->sort($builder, $sort);
        return $builder->paginate($limit ?? 10, ['*'], 'page', $page ?? 1);
    }

    public function getStatistics(CrmCompany $company): array
    {
        $budgetQuery = DB::select("SELECT SUM(crm_deal_commissions.budget_company) as budget FROM crm_deals
            JOIN crm_deal_commissions ON crm_deals.id = crm_deal_commissions.deal_id
            JOIN crm_companies ON crm_deals.company_id = crm_companies.id
            WHERE crm_companies.id = ?", [$company->id]);
        $hoursQuery = DB::select("SELECT COUNT(task_times.time_spent) as time_spent FROM crm_deals
            JOIN tasks ON crm_deals.id = tasks.taskable_id AND tasks.taskable_type = ?
            LEFT JOIN task_times ON task_times.task_id = tasks.id
            JOIN crm_companies ON crm_deals.company_id = crm_companies.id
            WHERE crm_companies.id = ?;", [CrmDeal::class, $company->id]);
        return [
            'createdAt' => $company->created_at,
            'budget' => $budgetQuery[0]->budget ?? 0,
            'hours' => (new EstimateParser())->toString((float)($hoursQuery[0]->time_spent ?? 0)),
        ];
    }



    /**
     * @param \Illuminate\Contracts\Database\Eloquent\Builder $builder
     * @param array                                           $filter
     *
     * @return void
     */
    private function access(Builder $builder, array $filter = []): void
    {
        /** @var User $user */
        $user = User::find($filter['userId'] ?? null);
        if ($user->hasPermissionTo('company.limit.my')) {
            $builder->where('responsible_user_id', $user->id);
        }
        if ($user->hasPermissionTo('company.limit.department')) {
            $builder->whereIn('responsible_user_id', $user->department->users->pluck('id'));
        }
        if ($user->hasPermissionTo('company.limit.task')) {
            $builder->whereHas('dealTasks', function (EloquentBuilder $query) use ($user) {
                $query->where('responsible_id', $user->id);
            })->orWhereHas('tasks', function (EloquentBuilder $query) use ($user) {
                $query->where('responsible_id', $user->id);
            });
        }
    }

    private function filter(Builder $builder, ?array $filter = []): void
    {
        if (empty($filter)) {
            return;
        }
        if (($filter['onlyMy'] ?? false) && auth()->check()) {
            $builder->where('responsible_user_id', auth()->user()->id ?? null);
        }
        if (!empty($filter['search'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('full_name', 'ilike', "%{$filter['search']}%");
                $query->orWhere('short_name', 'ilike', "%{$filter['search']}%");
                $query->orWhere('inn', 'ilike', "%{$filter['search']}%");
            });
        }
        if (!empty($filter['name'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('full_name', 'ilike', "%{$filter['name']}%");
                $query->orWhere('short_name', 'ilike', "%{$filter['name']}%");
            });
        }
        if (!empty($filter['inn'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('inn', $filter['inn']);
            });
        }
        if (!empty($filter['ogrn'])) {
            $builder->whereHas('entity', function (Builder $query) use ($filter) {
                $query->where('ogrn', $filter['ogrn']);
            });
        }
    }

    private function sort(Builder $builder, ?array $sort = []): void
    {
        if (empty($sort) || empty($sort['column']) || empty($sort['direction'])) {
            $builder->orderBy('created_at', 'desc');
        } elseif ($sort['column'] === 'inn') {
            $builder->orderBy('entities.inn', $sort['direction']);
        } elseif ($sort['column'] === 'ogrn') {
            $builder->orderBy('entities.ogrn', $sort['direction']);
        } elseif ($sort['column'] === 'name') {
            $builder->orderBy('entities.full_name', $sort['direction']);
        } else {
            $builder->orderBy('created_at', $sort['direction']);
        }
    }
}
