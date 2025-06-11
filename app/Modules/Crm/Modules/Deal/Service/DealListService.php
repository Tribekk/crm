<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\InactiveClientState;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaCursorDto;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaPaginatorDto;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealResource;
use App\Modules\Crm\Modules\Deal\Repository\DealListRepository;

readonly class DealListService
{
    public function __construct(
        private DealListRepository $repository
    )
    {
    }

    /**
     * @param CriteriaPaginatorDto $criteria
     *
     * @return array
     */
    public function getListWithPaginator(CriteriaPaginatorDto $criteria): array
    {
        $response = $this->repository->allByCriteria($criteria);
        return [
            'items' => DealResource::collection($response),
            'perPage' => $response->perPage(),
            'currentPage' => $response->currentPage(),
            'total' => $response->total(),
            'lastPage' => $response->lastPage(),
            'stat' => $this->getStat($criteria),
        ];
    }

    /**
     * @param CriteriaCursorDto $criteria
     *
     * @return array
     */
    public function getListGroupByStateWithCursor(CriteriaCursorDto $criteria): array
    {
        // Какие статусы запрашиваем, в зависимости от фильтров
        $builder = CrmState::query();
        if (!empty($criteria->state)) {
            $builder->where('id', $criteria->state);
        } else {
            if (!empty($criteria->filter->board)) {
                $builder->where('board_id', $criteria->filter->board);
            }
            if (!empty($criteria->filter->states)) {
                $builder->whereIn('id', $criteria->filter->states);
            }
            if (!empty($criteria->filter->statesNot)) {
                $builder->whereNotIn('id', $criteria->filter->statesNot);
            }
        }
        $states = collect($builder->get());

        $response = collect($states)->map(function (CrmState $state) use ($criteria) {
            $deals = $this->repository->allByCriteriaAndStateCursor($criteria, $state->id);
            return [
                'state' => $state,
                'stat' => empty($criteria->state) ? $this->getStat($criteria, $state->id) : [],
                'deals' => DealResource::collection($deals->items()),
                'next' => $deals->nextCursor() ? $deals->nextCursor()->encode() : null
            ];
        })->keyBy('state.id')->toArray();

        return [
            'items' => $response,
            'stat' => empty($criteria->state) ? $this->getStat($criteria) : [],
        ];
    }

    private function getStat(CriteriaPaginatorDto|CriteriaCursorDto $criteria, ?string $state = null): array
    {
        return [
            'preliminaryBudget' => $this->repository->preliminaryBudgetSum($criteria, $state),
            'budgetCompany' => $this->repository->budgetCompanySum($criteria, $state),
            'count' => $this->repository->count($criteria, $state),
        ];
    }
}
