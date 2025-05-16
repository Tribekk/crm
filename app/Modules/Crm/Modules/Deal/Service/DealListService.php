<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\InactiveClientState;
use App\Modules\Crm\Models\CrmBoard;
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
        $states = !empty($criteria->filter->board)
            ? (CrmBoard::find($criteria->filter->board)->getStatusesEnum())::cases()
            : array_merge(ActiveClientState::cases(), InactiveClientState::cases());
        if (!empty($criteria->filter->states)) {
            $states = collect($states)->filter(function (ActiveClientState|InactiveClientState $state) use ($criteria) {
                return in_array($state->value, $criteria->filter->states);
            })->toArray();
        }
        if (!empty($criteria->filter->statesNot)) {
            $states = collect($states)->filter(function (ActiveClientState|InactiveClientState $state) use ($criteria) {
                return !in_array($state->value, $criteria->filter->statesNot);
            })->toArray();
        }

        // Если запрашиваем конкретный статус
        if (!empty($criteria->state)) {
            $state = ActiveClientState::tryFrom($criteria->state)
                ?? InactiveClientState::tryFrom($criteria->state);
            $states = collect([$state]);
        }

        $response = collect($states)->map(function (ActiveClientState|InactiveClientState $status) use ($criteria) {
            $deals = $this->repository->allByCriteriaAnsStateCursor($criteria, $status->value);
            return [
                'state' => [
                    'id' => $status->value,
                    'title' => $status->getTitle(),
                    'color' => $status->getColor(),
                ],
                'stat' => empty($criteria->state) ? $this->getStat($criteria, $status->value) : [],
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
