<?php

namespace App\Modules\Crm\Modules\Base\Service;

use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\InactiveClientState;
use App\Modules\Crm\Modules\Base\Repository\SearchEngineRepository;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Source\Broker\BrokerSource;
use Illuminate\Support\Collection;

readonly class SearchEngineService
{
    public function __construct(
        private SearchEngineRepository $repository,
        private BrokerSource $brokerSource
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
        if (collect($result)->isEmpty()) {
            return $this->brokerSearch($search);
        }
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

    /**
     * @param string $inn
     *
     * @return Collection
     */
    private function brokerSearch(string $inn): Collection
    {
        try {
            $result = $this->brokerSource->findCompany($inn);
        } catch (\Exception $e) {
            return new Collection();
        }
        if (!$result || empty($result->data ?? null)) {
            return new Collection();
        }
        return collect($result->data)
            ->map(function ($item) {
                return collect([
                    'id' => $item->id,
                    'title' => $item->short_name,
                    'state' => null,
                    'description' => ($item->kpp ? "КПП {$item->kpp} " : "") . "ОГРН {$item->ogrn}",
                    'comment' => null,
                    'type' => 'broker',
                    'priority' => 3,
                    'created_at' => $item->date_reg
                ]);
            });
    }
}
