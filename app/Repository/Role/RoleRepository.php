<?php

declare(strict_types=1);

namespace App\Repository\Role;

use App\Repository\BaseAbstract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;

/**
 * Class RoleRepository
 *
 * @package App\Repository\Role
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RoleRepository extends BaseAbstract
{
    /**
     * UserRepository constructor.
     *
     * @param Role|null $role
     */
    public function __construct(Role $role = null)
    {
        if (!$role) {
            $role = new Role();
        }
        parent::__construct($role);
    }

    /**
     * Получение списка ролей
     *
     * @param array $request
     *
     * @return LengthAwarePaginator
     */
    public function getAll(array $request): LengthAwarePaginator
    {
        $this->query->select('roles.*');
        if (!empty($request['filter']['search'])) {
            $this->query->where(function (Builder $query) use ($request) {
                $query->where('roles.name', 'ILIKE', '%' . $request['filter']['search'] . '%');
            });
        }
        $this->query->orderBy('created_at');
        return $this->query->paginate($request['itemsPerPage'] ?? 20, ['*'], 'page', $request['page'] ?? 1);
    }
}
