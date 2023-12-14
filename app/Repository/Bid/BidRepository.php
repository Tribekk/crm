<?php

declare(strict_types=1);

namespace App\Repository\Bid;

use App\Models\Bids\Bid;
use App\Models\ModelNote;
use App\Enums\BankSlugEnum;
use App\Enums\DeliveryStateEnum;
use App\Models\User;
use App\Enums\BidTagsEnum;
use App\Enums\UserTypeEnum;
use App\Enums\BidStatusEnum;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Query\Builder;
use App\Enums\AgentSubUserAccessTypeEnum;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

/**
 * Class BidRepository
 *
 * @package    App\Repository\API
 */
class BidRepository extends BaseAbstract
{
    /**
     * @var array
     */
    protected array $filler = [];

    /** @var EloquentBuilder для подсчета статусов в фильтрах */
    protected $additionalQuery;

    /**
     * AgentRepository constructor.
     *
     * @param null|Bid $bid
     */
    public function __construct(Bid $bid = null)
    {
        if (!$bid) {
            $bid = new Bid();
        }
        parent::__construct($bid);
    }


    /**
     * Получение списка заявок для клиента/агента
     */
    public function filter(array $filter): self
    {
        /** @var User $user */
        $user = Auth::user();

        $this->filler = $filter;
        $this->query->leftJoin('users', 'bids.user_id', '=', 'users.id');
        $this->query->leftJoin('users as manager', 'bids.manager_id', '=', 'manager.id');
        $this->query->leftJoin('users as bid_curator', 'bids.curator_id', '=', 'bid_curator.id');

        $this->query->leftJoin('favorite_bids', function ($leftJoin) use ($user) {
            $leftJoin->on('bids.id', '=', 'favorite_bids.bid_id')->on('favorite_bids.user_id', '=', DB::raw('\''.$user->id.'\''));
        });

        $this->query->join('entities as principal', 'bids.principal_id', '=', 'principal.id');
        $this->query->join('extended_bids as extended', 'bids.id', '=', 'extended.bid_id');
        $this->query->join('commissions', 'bids.id', '=', 'commissions.bid_id');
        $this->query->leftJoin('entity_users as bid_principal_users', 'bid_principal_users.entity_id', '=', 'bids.principal_id');
        $this->query->leftJoin('deliveries', 'bids.id', '=', 'deliveries.bid_id');

        # Джоины для  реферальных заявок заявок
        $this->query->leftJoin('entity_users', 'entity_users.user_id', '=', 'bids.user_id');

        $this->applyFilter();
        $this->query->whereNotIn('bids.status', [BidStatusEnum::REMOVED()->getValue(), BidStatusEnum::VERIFY()->getValue()]);

        if ($user->type === UserTypeEnum::TYPE_AGENT()->getValue()) {
            $this->query->where(function (EloquentBuilder $query) use ($user) {
                # Свои заявки
                $query->where('bids.user_id', '=', $user->id);
            });
        } elseif ($user->type === UserTypeEnum::TYPE_ENTITY()->getValue()) {
            $this->query->where(function (EloquentBuilder $query) use ($user) {
                $query->where('bids.user_id', '=', $user->id);
                $query->orWhere('bid_principal_users.user_id', '=', $user->id);
            });
        }

        /*if (
            $user->type === UserTypeEnum::TYPE_ADMIN()->getValue() &&
            !$user->hasPermissionTo('bids.read-all')
        ) {
            if (!$user->hasPermissionTo('bids.read')) {
                $this->query->where('bids.id', '=', -1);
            } else {
                if ($user->hasRole('curator')) {
                    $this->query->where(function (EloquentBuilder $query) use ($user) {
                        $query->where('agent_users.curator_id', '=', $user->id);
                        $query->orWhereRaw('agent_users.additional_curators::jsonb @> \'' . $user->id . '\'');
                        $query->orWhere('referral_curators.id', '=', $user->id);
                    });
                }
                # Страховщик
                if ($user->hasRole('insurer')) {
                    # Отображаем только заявки c тэгом 'Требуется страховка'
                    $this->query->whereRaw('bids.tags::jsonb @> \'"' . BidTagsEnum::INSURANCE_REQUIRED . '"\'');
                }
                # Менеджер отказных заявок
                if ($user->hasRole('declined-bids-manager')) {
                    # Отображаем только заявки c тэгом 'Отказ банка для заявки с суммой заявки >= 10 млн'
                    $this->query->whereRaw('bids.tags::jsonb @> \'"' . BidTagsEnum::DECLINED_OVER_10_MILLION . '"\'');
                }
            }
        }*/

        $this->query->select(
            [
                'bids.id', 'bids.external_id', 'bids.number_request', 'bids.status', 'bids.bg_type', 'bids.contract_type', 'bids.bidding_law',  'bids.tags',
                'bids.created_at', 'bids.updated_at', 'bids.auto_offer', 'bids.group_id',
                'manager.fio as managerFio', 'bid_curator.fio as bidCuratorFio', 'users.type', 'bids.urgency_level',
                'bids.bg_days', 'bids.source', 'bids.bank_slug', 'bids.date_finish', 'bids.status', 'bids.active_at', 'bids.urgency',
                'bids.agent_activity', 'bids.reasons_refusal',
                DB::raw('CASE WHEN favorite_bids.bid_id is null THEN null ELSE true END as favorite'),
                'bids.exec_sum', 'extended.verification_passed', 'extended.prof_signed', 'extended.payment_received', 'extended.release_date',
                'commissions.yofin_profit', 'extended.purchase', 'extended.bidding_date', 'extended.date_next_touch',
                'principal.id as principal_id', 'principal.inn as principal_inn', 'principal.short_name as principal_short_name',
                'commissions.sub_rewards', 'commissions.basic_commission', 'commissions.final_commission', 'commissions.reward_excess', 'extended.alleged_date_issue',
                'deliveries.state as delivery_state',
            ]
        );

        # ФИО для столбца Агент:
        # Если заявка агента, то выводим ФИО агента.
        # Если заявка клиентская - реферальная, то выводим ФИО агента, который привел клиента
        # Если заявка клиентская, то ничего не выводим

        if (!empty($this->filler['sort']['order_by'])) {
            $sortKey = $this->filler['sort']['order_by'] . ($this->filler['sort']['direction'] ? '.' . $this->filler['sort']['direction'] : '');
            $cacheSort = Cache::get('bids.sort-by');
            $cacheSort ??= [];
            $cacheSort[$sortKey] ??= 0;
            $cacheSort[$sortKey]++;
            Cache::put('bids.sort-by', $cacheSort);
            # Если дефолтная сортировка по уровню срочности
            if ($this->filler['sort']['order_by'] === 'urgency_level') {
                $this->query->orderByRaw('bids.urgency_level DESC, id DESC');
            } elseif ($this->filler['sort']['order_by'] === 'id') {
                # Заявки, отправленные на доработку
                if ($user->type === UserTypeEnum::TYPE_AGENT()->getValue() || $user->type === UserTypeEnum::TYPE_ENTITY()->getValue()) {
                    $this->query->orderByRaw('CASE WHEN bids.status = 13 THEN 0 ELSE 1 END ASC');
                }
                $this->query->orderBy($this->filler['sort']['order_by'], $this->filler['sort']['direction']);
            } else {
                $this->query->orderBy($this->filler['sort']['order_by'], $this->filler['sort']['direction']);
            }
        } elseif (!empty($this->filler['sortByUrgency']) && $this->filler['sortByUrgency']) {
            $this->query->orderByRaw('bids.urgency_level DESC, id DESC');
        }

        $this->additionalQuery = clone $this->query;
        return $this;
    }

    /**
     * Сгрупировать по статусам
     *
     * @return array
     */
    public function getGroupStatusesCount(): array
    {
        return $this->additionalQuery
            ->select(['bids.status', DB::raw('count(*)')])
            ->reorder()
            ->groupBy('bids.status')
            ->get()
            ->toArray();
    }

    /**
     * Группировка по агентам
     *
     * @return array
     */
    public function getGroupAgents(): array
    {
        return $this->additionalQuery
            ->select(['agent_users.fio', 'agent_users.user_id', DB::raw('count(*)')])
            ->where('agent_users.user_id', '!=', null)
            ->reorder('agent_users.fio')
            ->groupBy('agent_users.user_id', 'agent_users.fio')
            ->get()
            ->toArray();
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Pagination\LengthAwarePaginator
     */
    public function getPaginate(): \Illuminate\Contracts\Pagination\LengthAwarePaginator|LengthAwarePaginator
    {
        return $this->query->paginate($this->filler['itemsPerPage'] ?? 10, ['*'], 'page', $this->filler['page'] ?? 1);
    }

    /**
     * @return \Illuminate\Support\Collection|array
     */
    public function getAll(): Collection|array
    {
        return $this->query->get();
    }

    /**
     * @param null|int $limit
     *
     * @return \Illuminate\Support\Collection|array
     */
    public function getAllForExcel(int $limit = null): Collection|array
    {
        $subQuery = ModelNote::query()
            ->selectRaw("MAX(id) as id")
            ->where('subject_type', 'App\Models\Bid')
            ->groupBy(['subject_type', 'subject_id']);

        $joinQuery = ModelNote::query()
            ->select('model_notes.*')
            ->joinSub($subQuery, 'sub', 'sub.id', '=', 'model_notes.id');

        $query = clone $this->query;
        $query->leftJoinSub($joinQuery, 'mn', 'mn.subject_id', '=', 'bids.id');
        $query->addSelect(['mn.note as last_comment']);
        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Для суб агентов отдаем заявки в зависимости от их доступа
     */
    public function checkSubAgentAccess(): void
    {
        /** @var \App\Models\AgentSubUser $subAgent */
        /*$subAgent = Auth::user()->subAgent;

        if ($subAgent->access_type === AgentSubUserAccessTypeEnum::ACCESS_ALL()->getValue()) {
            $this->query->where('bids.user_id', '=', $subAgent->parentAgent->user->id);
        }
        if ($subAgent->access_type === AgentSubUserAccessTypeEnum::ACCESS_FREE()->getValue()) {
            $this->query->where(
                function ($query) use ($subAgent) {
                    $this->query->where('bids.user_id', '=', $subAgent->parentAgent->user->id);
                    $query->whereNull('bid_sub_user.sub_user_id');
                    $query->orWhere('bid_sub_user.sub_user_id', $subAgent->id);
                }
            );
        }
        if ($subAgent->access_type === AgentSubUserAccessTypeEnum::ACCESS_OWN()->getValue()) {
            $this->query->where('bid_sub_user.sub_user_id', '=', $subAgent->id);
        }*/
    }

    /**
     * Применить фильтр
     */
    public function applyFilter(): void
    {
        if (!empty($this->filler['filter']['status'])) {
            $this->query->where('bids.status', $this->filler['filter']['status']);
        }

        if (!empty($this->filler['filter']['bidId'])) {
            $this->query->where('bids.number_request', 'LIKE', '%' . $this->filler['filter']['bidId'] . '%');
        }

        if (!empty($this->filler['filter']['externalId'])) {
            $this->query->where('bids.external_id', 'LIKE', '%' . $this->filler['filter']['externalId'] . '%');
        }

        if (!empty($this->filler['filter']['multibidGroup'])) {
            $this->query->where('bids.group_id', '=', $this->filler['filter']['multibidGroup']);
        }
        if (!empty($this->filler['filter']['principalInn'])) {
            $this->query->where('principal.inn', 'LIKE', '%' . $this->filler['filter']['principalInn'] . '%');
        }
        if (!empty($this->filler['filter']['principalName'])) {
            $this->query->where(
                function ($query) {
                    $query->where('principal.short_name', 'ILIKE', '%' . $this->filler['filter']['principalName'] . '%')
                        ->orWhere('principal.full_name', 'ILIKE', '%' . $this->filler['filter']['principalName'] . '%');
                }
            );
        }
        if (!empty($this->filler['filter']['curator'])) {
            $this->query->where(function (EloquentBuilder $query) {
                $query->where('curators.fio', 'ILIKE', '%' . $this->filler['filter']['curator'] . '%');
                $query->orWhere('referral_curators.fio', 'ILIKE', '%' . $this->filler['filter']['curator'] . '%');
            });
        }
        if (!empty($this->filler['filter']['agentFio'])) {
            $this->query->where(function (EloquentBuilder $query) {
                $query->where('users.fio', 'ILIKE', '%' . $this->filler['filter']['agentFio'] . '%');
                $query->orWhere('referral_agents.fio', 'ILIKE', '%' . $this->filler['filter']['agentFio'] . '%');
            });
        }
        if (!empty($this->filler['filter']['agentEntity'])) {
            $this->query->where(
                function ($query) {
                    $query->where('agent_entity.short_name', 'ILIKE', '%' . $this->filler['filter']['agentEntity'] . '%')
                        ->orWhere('agent_entity.full_name', 'ILIKE', '%' . $this->filler['filter']['agentEntity'] . '%');
                }
            );
        }
        if (!empty($this->filler['filter']['purchase'])) {
            $this->query->where('extended.purchase', 'ILIKE', '%' . $this->filler['filter']['purchase'] . '%');
        }
        if (!empty($this->filler['filter']['dateReleasedStart'])) {
            $this->query->whereRaw('to_char(extended.release_date,\'YYYY-MM-DD\') >= \'' . $this->filler['filter']['dateReleasedStart'] . '\'');
        }
        if (!empty($this->filler['filter']['dateReleasedEnd'])) {
            $this->query->whereRaw('to_char(extended.release_date,\'YYYY-MM-DD\') <= \'' . $this->filler['filter']['dateReleasedEnd'] . '\'');
        }

        if (!empty($this->filler['filter']['allegedDateIssueStart'])) {
            $this->query->where('extended.alleged_date_issue', '>=', $this->filler['filter']['allegedDateIssueStart']);
        }
        if (!empty($this->filler['filter']['allegedDateIssueEnd'])) {
            $this->query->where('extended.alleged_date_issue', '<=', $this->filler['filter']['allegedDateIssueEnd']);
        }

        if (!empty($this->filler['filter']['dateNextTouchStart'])) {
            $this->query->where('extended.date_next_touch', '>=', $this->filler['filter']['dateNextTouchStart']);
        }
        if (!empty($this->filler['filter']['dateNextTouchEnd'])) {
            $dateNextTouchEnd = Carbon::parse($this->filler['filter']['dateNextTouchEnd'])->format('Y-m-d 23:59:59');
            $this->query->where('extended.date_next_touch', '<=', $dateNextTouchEnd);
        }

        if (!empty($this->filler['filter']['dateCreatedStart'])) {
            $this->query->where('bids.created_at', '>=', $this->filler['filter']['dateCreatedStart']);
        }
        if (!empty($this->filler['filter']['dateCreatedEnd'])) {
            $this->query->where('bids.created_at', '<=', $this->filler['filter']['dateCreatedEnd']);
        }

        if (!empty($this->filler['filter']['dateUpdatedStart'])) {
            $this->query->where('bids.updated_at', '>=', $this->filler['filter']['dateUpdatedStart']);
        }
        if (!empty($this->filler['filter']['dateUpdatedEnd'])) {
            $this->query->where('bids.updated_at', '<=', $this->filler['filter']['dateUpdatedEnd']);
        }

        if (!empty($this->filler['filter']['sumFrom'])) {
            $this->query->where('bids.exec_sum', '>=', $this->filler['filter']['sumFrom']);
        }
        if (!empty($this->filler['filter']['sumTo'])) {
            $this->query->where('bids.exec_sum', '<=', $this->filler['filter']['sumTo']);
        }

        if (!empty($this->filler['filter']['statuses'])) {
            $this->query->whereIn('bids.status', $this->filler['filter']['statuses']);
        }

        if (!empty($this->filler['filter']['agents'])) {
            $this->query->whereIn('bids.user_id', $this->filler['filter']['agents']);
        }

        if (!empty($this->filler['filter']['signs'])) {
            if (in_array('AUTO_OFFER', $this->filler['filter']['signs'])) {
                $this->query->where('bids.auto_offer', true);
            }
            if (in_array('PAYMENT_RECEIVED', $this->filler['filter']['signs'])) {
                $this->query->where('extended.payment_received', true);
            }
            if (in_array('VERIFICATION_PASSED', $this->filler['filter']['signs'])) {
                $this->query->where('extended.verification_passed', true);
            }
            if (in_array('PROF_SIGNED', $this->filler['filter']['signs'])) {
                $this->query->where('extended.prof_signed', true);
            }
        }

        if (!empty($this->filler['filter']['banks'])) {
            // TODO: временно, от задвоения ОТП-Банка (BASE-2318)
            if (in_array('otpBankBg', $this->filler['filter']['banks'])) {
                $this->filler['filter']['banks'][] = 'otpBankKik';
            }
            if (in_array('qiwibank', $this->filler['filter']['banks'])) {
                $this->filler['filter']['banks'][] = 'qiwibankKik';
            }
            // todo костыль от задваивания Модуль банка
            if (in_array(BankSlugEnum::MODULEBANK, $this->filler['filter']['banks'])) {
                $this->filler['filter']['banks'][] = 'module';
            }
            $this->query->whereIn('bids.bank_slug', $this->filler['filter']['banks']);

        }

        if (!empty($this->filler['filter']['contractTypes'])) {
            $this->query->whereIn('bids.contract_type', $this->filler['filter']['contractTypes']);
        }
        if (!empty($this->filler['filter']['tags'])) {
            foreach ($this->filler['filter']['tags'] as $tag) {
                $this->query->whereRaw('bids.tags::jsonb @> \'"' . $tag . '"\'');
            }
        }

        if (!empty($this->filler['filter']['bgTypes'])) {
            $this->query->whereIn('bids.bg_type', $this->filler['filter']['bgTypes']);
        }
        if (!empty($this->filler['filter']['managers'])) {
            $this->query->whereIn('manager.id', $this->filler['filter']['managers']);
        }
        if (isset($this->filler['filter']['noManager']) && $this->filler['filter']['noManager']) {
            $this->query->whereNull('manager.id');
        }

        if (!empty($this->filler['filter']['favorite'])) {
            $this->query->whereNotNull('favorite_bids.bid_id');
        }
        if (!empty($this->filler['filter']['activeBid'])) {
            $this->query->whereIn('bids.status', [
                BidStatusEnum::PASSED_TO_BANK()->getValue(),
                BidStatusEnum::PROPOSAL_SENT()->getValue(),
                BidStatusEnum::PROPOSAL_ACCEPTED()->getValue(),
                BidStatusEnum::PROPOSAL_PREPARATION()->getValue(),
                BidStatusEnum::RETURNED_TO_REWORK()->getValue(),
                BidStatusEnum::VERIFY()->getValue(),
                BidStatusEnum::WAITING_SIGNING()->getValue(),
                BidStatusEnum::REVIEW()->getValue(),
                BidStatusEnum::MATCHING()->getValue(),
            ]);
        }

        if (!empty($this->filler['filter']['hideActiveBids'])) {
            $this->query->whereNull('bids.active_at');
        }

        if (!empty($this->filler['filter']['deliveryStates'])) {
            $this->query
                ->where(function (EloquentBuilder $builder) {
                    $builder->whereIn('deliveries.state', $this->filler['filter']['deliveryStates']);
                    $builder->when(in_array(DeliveryStateEnum::NOT_REQUESTED, $this->filler['filter']['deliveryStates']), function (EloquentBuilder $builder) {
                        $builder->orWhereNull('deliveries.state');
                    });
                });
        }

        if (!empty($this->filler['filter']['urgencyLevels'])) {
            $this->query->whereIn('bids.urgency_level', $this->filler['filter']['urgencyLevels']);
        }

    }


}
