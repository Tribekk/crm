<?php

declare(strict_types=1);

namespace App\Repository\Role;

use App\Http\Dto\Role\CreateRoleDto;
use App\Http\Dto\Role\UpdateRoleDto;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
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
     * @param array|null $filter
     * @param int|null   $page
     * @param int|null   $limit
     *
     * @return LengthAwarePaginator
     */
    public function getAll(array|null $filter, int|null $page, int|null $limit): LengthAwarePaginator
    {
        $this->query->select('roles.*');
        if (!empty($filter['search'] ?? null)) {
            $this->query->where(function (Builder $query) use ($filter) {
                $query->where('roles.name', 'ILIKE', '%' . $filter['search'] . '%');
            });
        }
        $this->query->orderBy('created_at');
        return $this->query->paginate($limit ?? 10, ['*'], 'page', $page ?? 1);
    }

    /**
     * @param CreateRoleDto $dto
     *
     * @return Role
     */
    public function create(CreateRoleDto $dto): Role
    {
        $role = new Role();
        $role->name = $dto->name;
        $role->save();
        $role->permissions()->sync($dto->permissions);
        return $role;
    }

    /**
     * @param Role          $role
     * @param UpdateRoleDto $dto
     *
     * @return Role
     */
    public function update(Role $role, UpdateRoleDto $dto): Role
    {
        $role->name = $dto->name;
        $role->permissions()->sync($dto->permissions);
        $role->save();
        return $role;
    }

    /**
     * @param Model $model
     *
     * @return bool
     */
    public function delete(Model $model): bool
    {
        DB::delete('DELETE FROM model_has_roles WHERE role_id = ?', [$model->id]);
        return parent::delete($model);
    }
}
