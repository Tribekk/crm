<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Class UserManagerService
 *
 * @package App\Service\User
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UserManagerService
{
    /**
     * @return Collection
     */
    public static function getManagersGroupByDepartment(): Collection
    {
        return User::query()
            ->select(['departments.id as department_id', 'departments.title as department_title', 'users.id as manager_id', 'users.fio as manager_fio'])
            ->join('departments', 'departments.id', '=', 'users.department_id')
            ->with(['department', 'position'])
            ->whereHas('position', function (Builder $query) {
                $query->where('is_manager', true);
            })
            ->get()
            ->groupBy('department_id')
            ->map(function ($items) {
                return [
                    'department_id' => $items[0]->department_id,
                    'department_title' => $items[0]->department_title,
                    'managers' => collect($items)->map(function ($manager) {
                        return [
                            'manager_id' => $manager->manager_id,
                            'manager_fio' => $manager->manager_fio
                        ];
                    })
                ];
            });
    }
}
