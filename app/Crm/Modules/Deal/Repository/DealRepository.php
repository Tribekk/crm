<?php

namespace App\Crm\Modules\Deal\Repository;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Crm\Modules\Deal\Dto\CreateDealDto;
use App\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DealRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDeal::class;
    }

    public function create(CreateDealDto $dto): CrmDeal
    {
        /** @var CrmDeal $model */
        $model = $this->performCreate($dto);

        return $model;
    }

    public function getAllWithRelationsByBoardId(string $boarId): Collection
    {
        return $this->getAllWithRelationsBuilder()
            ->select('crm_deals.*')
            ->join('crm_boards', 'crm_boards.id', '=', 'crm_deals.board_id')
            ->where('crm_deals.board_id', $boarId)
            ->get();
    }

    public function getAllWithRelations(): Collection
    {
        return $this->getAllWithRelationsBuilder()->get();
    }

    public function changeState(ChangeStateDto $dto): void
    {
        $this->performUpdateById($dto);
    }

    public function getHistory(CrmDeal $deal): Collection
    {
        $events = $deal->events
            ->merge($deal->company->events)
            ->merge($deal->company->entity->events)
            ->merge($deal->comments()->with('user')->get());

        return $events->sortBy('created_at');
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->getQuery()
            ->with(['company.entity', 'board', 'responsibleUser']);
    }
}
