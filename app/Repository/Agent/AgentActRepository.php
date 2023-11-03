<?php

declare(strict_types=1);

namespace App\Repository\Agent;

use App\Models\User;
use App\Models\AgentAct;
use App\Enums\UserTypeEnum;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * Class AgentActRepository
 *
 * @package App\Repository
 */
class AgentActRepository extends BaseAbstract
{
    /**
     * AgentActRepository constructor.
     *
     * @param AgentAct $model
     */
    public function __construct(AgentAct $model)
    {
        parent::__construct($model);
    }
    
    /**
     * Получить список актов агентов
     *
     * @param null|array $data
     *
     * @return LengthAwarePaginator
     */
    public function allByAgent(array $data = null): LengthAwarePaginator
    {
        $this->query->with('agent');
        
        $filter = $data['filter'] ?? [];
        $page = $data['page'] ?? 1;
        $itemsPerPage = $data['items_per_page'] ?? null;
        
        /** @var User $user */
        $user = auth()->user();
        
        $this->query->where('agent_id', $user->agent->id);
        $this->query->where('hidden_for_agent', false);
        
        $this->applyDataFilter($filter);
        
        // если выданных БГ нет
        $this->query->where('count', '>', 0);
        
        $this->query->orderByDesc('date');
        
        return $this->query->paginate($itemsPerPage ?? 20, ['*'], 'page', $page ?? 1);
    }
    
    /**
     * Получить список актов агентов
     *
     * @param null|array $data
     *
     * @return LengthAwarePaginator
     */
    public function all(array $data = null): LengthAwarePaginator
    {
        $this->query->with('agent');
        
        $filter = $data['filter'] ?? [];
        $page = $data['page'] ?? 1;
        $itemsPerPage = $data['items_per_page'] ?? null;
        
        if (!empty($filter['agent_id'])) {
            $this->query->where('agent_id', $filter['agent_id']);
        }
        if (!empty($filter['paid'])) {
            $this->query->where('is_paid', true);
        }
        if (!empty($filter['signed'])) {
            $this->query->where('sig_flag', '>', 0);
        }

        if (!empty($filter['unsigned'])) {
            $this->query->where('sig_flag', '=', 0);
        }
        
        if (!empty($filter['premium'])) {
            $this->query->whereHas(
                'agent',
                static function ($query) use ($filter) {
                    $query->where('priority_status', '>', 0);
                }
            );
        }
        
        // если поиск по агенту
        if (!empty($filter['agentName'])) {
            // поиск по названию организации
            $this->query->whereHas(
                'agent.entity',
                static function ($query) use ($filter) {
                    $query->where('full_name', 'ILIKE', "%{$filter['agentName']}%");
                }
            );
        }
    
        if (isset($filter['type']) && $filter['type'] !== 'ALL') {
            $this->query->where('agreement_target', $filter['type']);
        }
        
        /** Показывать акты только своих агентов */
        if (
            Auth::user()->type === UserTypeEnum::TYPE_ADMIN()->getValue() &&
            !Auth::user()->hasPermissionTo('agents.read-all') &&
            Auth::user()->hasRole('curator')
        ) {
            $this->query->whereHas(
                'agent',
                static function ($query) {
                    $query->where('curator_id', '=', Auth::user()->id);
                }
            );
        }
        
        $this->applyDataFilter($filter);
    
        if (empty($filter['empty'])) {
            $this->query->where('count', '>', 0);
        }

        $this->query->orderByDesc('agent_acts.date');
        
        return $this->query->paginate($itemsPerPage ?? 20, ['*'], 'page', $page ?? 1);
    }
    
    /**
     * Получить список актов агентов
     *
     * @param null|array $data
     *
     * @return array
     */
    public function statistic(array $data = null): array
    {
        $filter = $data['filter'] ?? [];
        
        /** @var User $user */
        $user = auth()->user();
        
        if ($user->isAgent()) {
            $this->query->where('agent_id', $user->agent->id);
        }
        
        /** Показывать акты только своих агентов */
        if (
            Auth::user()->type === UserTypeEnum::TYPE_ADMIN()->getValue() &&
            !Auth::user()->hasPermissionTo('agents.read-all') &&
            Auth::user()->hasRole('curator')
        ) {
            $this->query->whereHas(
                'agent',
                static function ($query) {
                    $query->where('curator_id', '=', Auth::user()->id);
                }
            );
        }
        
        // вывод за год
        if (isset($filter['year'])) {
            $this->query->whereYear('date', $filter['year']);
        }
        
        // вывод за выбранный список месяцев
        if (isset($filter['month'])) {
            $this->query->whereMonth('date', $filter['month']);
        }
        
        if ($user->isAgent()) {
            $this->query->where('hidden_for_agent', false);
        }
        // если выданных БГ нет
        $this->query->where('count', '>', 0);
        
        $this->query->selectRaw('COUNT(*) act_count, SUM(count) as count_bids, SUM(commission) as sum_agent_commission, SUM(sum) as sum_bids');
    
        $statistic = $this->query->first()->toArray();
        $response = [
            'actCount' => $statistic['act_count'],
            'countBids' => $statistic['count_bids'],
            'sumAgentCommission' => $statistic['sum_agent_commission'],
            'sumBids' => $statistic['sum_bids'],
        ];
        
        $this->query->where('sig_flag', '>', 0);
        $this->query->selectRaw('count(*) as act_signed_count');
        $statistic = $this->query->first()->toArray();
        $response['actSignedCount'] = $statistic['act_signed_count'];
        
        return $response;
    }

    /**
     * @param array $filter
     * @return void
     */
    private function applyDataFilter(array $filter): void
    {
        if (isset($filter['isCustomPeriod']) && $filter['isCustomPeriod']) {
            $from = (new Carbon())->setDay(1)->setMonth($filter['dateRange']['fromMonth'])->setYear($filter['dateRange']['fromYear']);
            $this->query->whereDate('date', '>=', $from->format('Y-m-d'));

            $to = (new Carbon())->setDay(1)->setMonth($filter['dateRange']['toMonth'])->setYear($filter['dateRange']['toYear']);
            $toDate = $to->endOfMonth()->format('Y-m-d');
            
            $this->query->whereDate('date', '<=', $toDate);
        } else {
            if (isset($filter['year'])) {
                $this->query->whereYear('date', $filter['year']);
            }
            if (isset($filter['month'])) {
                $this->query->whereMonth('date', $filter['month']);
            }
        }
    }
}
