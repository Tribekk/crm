<?php

namespace App\Crm\Modules\Boards\Repository;

use App\Crm\Models\CrmBoard;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Database\Eloquent\Builder;

class BoardRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmBoard::class;
    }

    public function getQuery(): Builder
    {
        $query = parent::getQuery();
        return $query->orderBy('priority');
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
}
