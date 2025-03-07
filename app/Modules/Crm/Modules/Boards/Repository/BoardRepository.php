<?php

namespace App\Modules\Crm\Modules\Boards\Repository;

use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class BoardRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmBoard::class;
    }

    public function getDealsWithRelations(string $boardId): Collection
    {
        return $this->getAllWithRelationsBuilder()
            ->where('crm_boards.id', '=', $boardId)
            ->get();
    }

    private function getAllWithRelationsBuilder(): Builder
    {
        return $this->getQuery()
            ->with(['deals.company.entity', 'deals.responsibleUser']);
    }

    public function getQuery(): Builder
    {
        $query = parent::getQuery();
        return $query->orderBy('priority');
    }
}
