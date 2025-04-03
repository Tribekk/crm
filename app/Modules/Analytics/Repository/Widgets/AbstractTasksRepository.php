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
            return $a->id === $this->currentUser->id ? -1 : ($b->id === $this->currentUser->id ? 1 : 0);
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
     * @return array
     */
    abstract public function analytics(): array;
}
