<?php

namespace App\Crm\Modules\Base\Service;

use App\Crm\Enums\ActiveClientState;
use App\Crm\Enums\InactiveClientState;
use App\Crm\Modules\Base\Repository\SearchEngineRepository;
use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Support\Collection;

readonly class SearchEngineService
{
    public function __construct(
        private SearchEngineRepository $repository,
    )
    {
    }

    /**
     * @param string   $search
     * @param int|null $limit
     * @param int|null $page
     *
     * @return Collection
     */
    public function search(string $search, ?int $limit = null, ?int $page = null): Collection
    {
        $result = $this->repository->search($search, $limit, $page);
        return collect($result)->map(function ($item) {
            if ($item->type === 'deal') {
                $state = ActiveClientState::tryFrom($item->state)
                    ?? InactiveClientState::tryFrom($item->state)
                    ?? null;
                $item->color = $state?->getColor();
                $item->state_title = $state?->getTitle();
            }
            if ($item->type === 'task') {
                $state = TaskStatus::tryFrom($item->state)
                    ?? null;
                $item->color = $state?->getColor();
                $item->state_title = $state?->getTitle();
            }
            return $item;
        });
    }
}
