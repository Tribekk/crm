<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Repository\User\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

abstract class AbstractTasksRepository
{
    protected Collection $curators;
    protected User $currentUser;
    protected array $scheme;
    public function __construct(protected FilterDTO $filter)
    {
        $this->currentUser = $this->filter->getUser();
        $this->curators = collect((new UserRepository())->getAllCuratorWithPeople())->sort(function ($a, $b) {
            if ($a->id === $this->currentUser->id) {
                return -1;
            }
            if ($b->id === $this->currentUser->id) {
                return 1;
            }
            return $a->fio > $b->fio;
        })->keyBy('id')->map(function (User $curator) {
            return [
                'fio' => $curator->fio,
                'persons' => $curator->curatorPeople->keyBy('id')->map(function (User $person) {
                    return [
                        'fio' => $person->fio
                    ];
                })
            ];
        });
    }

    /**
     * @return Collection
     */
    abstract public function analytics(): Collection;

    abstract protected function sum(array $curator): array;

    /**
     * @param array $result
     *
     * @return Collection
     */
    protected function prepare(array $result): Collection
    {
        $result = collect($result)->groupBy(['curator_id'])->filter(function ($responsible, $curatorId) {
            return $this->curators[$curatorId] ?? null;
        })->map(function ($responsible) {
            return [
                'id' => $responsible[0]->curator_id,
                'fio' => $responsible[0]->curator_fio,
                'persons' => $responsible,
            ];
        });
        $result = $this->prepareWithAllPersons($result);
        $result = $this->managersFilter($result);
        return $result->map(function ($curator) {
            return $this->sum($curator);
        });
    }

    /**
     * @param Collection $result
     *
     * @return Collection
     */
    protected function prepareWithAllPersons(Collection $result): Collection
    {
        $curators = $this->getScheme();
        foreach ($result as $curatorId => $curator) {
            if (empty($curators[$curatorId])) {
                $curators[$curatorId] = $curator;
            }
            foreach ($curator['persons'] as $person) {
                $curators[$curatorId]['persons'][$person->id] = $person;
            }
        }
        return collect($curators);
    }

    /**
     * @return array
     */
    protected function getScheme(): array
    {
        return $this->curators->map(function ($curator, $curatorId) {
            $persons = $curator['persons']->map(function ($person, $personId) {
                return array_merge([
                    'id' => $personId,
                    'fio' => $person['fio'],
                ], $this->scheme);
            });
            return array_merge([
                'id' => $curatorId,
                'fio' => $curator['fio'],
                'persons' => $persons,
            ], $this->scheme);
        })->toArray();
    }

    protected function managersFilter(Collection $curators): Collection
    {
        if (empty($this->filter->getManagers())) {
            return $curators;
        }
        return $curators->map(function ($curator) {
            $curator['persons'] = $curator['persons']->filter(function ($person) {
                return !empty($person['id'] ?? $person->id ?? null)
                    && in_array($person['id'] ?? $person->id, $this->filter->getManagers());
            });
            return $curator;
        })->filter(function ($curator) {
            return $curator['persons']->isNotEmpty();
        });
    }
}
