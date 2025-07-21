<?php

namespace App\Modules\Crm\Modules\Base\Service;

use App\Modules\Crm\Modules\Base\Repository\SearchEngineRepository;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Source\Broker\BrokerSource;
use App\Source\EgrulItsoftRu\EgrulItsoftRuSource;
use Illuminate\Support\Collection;

readonly class SearchEngineService
{
    public function __construct(
        private SearchEngineRepository $repository,
        private EgrulItsoftRuSource $egrulSource,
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
            return $this->egrulSearch($search);
        }
        return collect($result)->map(function ($item) {
            if ($item->type === 'task') {
                $state = TaskStatus::tryFrom($item->state) ?? null;
                $item->color = $state?->getColor();
                $item->state_title = $state?->getTitle();
            }
            return $item;
        });
    }

    /**
     * @param string $input
     *
     * @return Collection
     */
    private function egrulSearch(string $input): Collection
    {
        $result = $this->egrulSource->search($input);
        if (!$result) {
            return new Collection();
        }
        return collect([[
            'id' => $this->getBrokerId($input),
            'title' => $result->shortName,
            'state' => $result->status,
            'description' => ($result->kpp ? "КПП {$result->kpp} " : "") . "ОГРН {$result->ogrn}",
            'comment' => null,
            'type' => 'egrul',
            'priority' => 3,
            'created_at' => $result->registrationDate->format('Y-m-d')
        ]]);
    }

    /**
     * @param string $inn
     *
     * @return string|null
     */
    private function getBrokerId(string $inn): string|null
    {
        try {
            $result = $this->brokerSource->findCompany($inn);
        } catch (\Exception $e) {
            return null;
        }
        if (!$result || empty($result->data ?? null)) {
            return null;
        }
        return collect($result->data)->first()->id;
    }
}
