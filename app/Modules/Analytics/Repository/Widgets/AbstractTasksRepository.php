<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Repository\User\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

abstract readonly class AbstractTasksRepository
{
    protected Collection $curators;
    protected User $currentUser;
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

    protected function managersFilter(Collection $curators): Collection
    {
        if (empty($this->filter->getManagers())) {
            return $curators;
        }
        return $curators->map(function ($curator) {
            $curator['persons'] = $curator['persons']->filter(function ($person) {
                return in_array($person['id'], $this->filter->getManagers());
            });
            return $curator;
        })->filter(function ($curator) {
            return $curator['persons']->isNotEmpty();
        });
//        $managers = $this->filter->getImplodeManagers();
//        return " AND tasks.responsible_id IN ($managers) ";
    }
}
