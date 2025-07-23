<?php

declare(strict_types=1);

namespace App\Repository\User;

use App\Models\User;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class UserRepository
 *
 * @package App\Repository\API
 */
class UserRepository extends BaseAbstract
{
    /**
     * UserRepository constructor.
     *
     * @param null|User $user
     */
    public function __construct(User $user = null)
    {
        if (!$user) {
            $user = new User();
        }
        parent::__construct($user);
    }

    /**
     * Получение списка пользователей
     *
     * @param array $request
     *
     * @return LengthAwarePaginator
     */
    public function allByFilter(array $request): LengthAwarePaginator
    {
        $this->query->select('users.*');
        $this->query->addSelect(DB::raw('array_to_json(roles.roles)'));
        $this->query->leftJoin(DB::raw('(SELECT model_id as user_id, ARRAY_AGG(role_id) as roles FROM model_has_roles GROUP BY model_id) as roles'), 'roles.user_id', '=', 'users.id');
        $this->query->whereNull('users.deleted_at');
        if (!empty($request['filter']['roles'] ?? null)) {
            $roles = $request['filter']['roles'];
            $this->query->where(function (Builder $query) use ($roles) {
                foreach ($roles as $role) {
                    $query->orWhereRaw('\'' . $role . '\' in (select * from unnest(roles.roles))');
                }
            });
        }
        if (!empty($request['filter']['hideBlock']) && $request['filter']['hideBlock'] == 'true') {
            $this->query->where('users.is_blocked', false);
        }
        if (!empty($request['filter']['search'])) {
            $this->query->where(function (Builder $query) use ($request) {
                $query->where('users.email', 'ILIKE', '%' . $request['filter']['search'] . '%');
                $query->orWhere('users.fio', 'ILIKE', '%' . $request['filter']['search'] . '%');
            });
        }
        if (!empty($request['filter']['departments'])) {
            $this->query->whereIn('users.department_id', $request['filter']['departments']);
        }

        $this->query->orderBy('created_at');

        return $this->query->paginate($request['itemsPerPage'] ?? 20, ['*'], 'page', $request['page'] ?? 1);
    }

    /**
     * @param int $userId
     *
     * @return array
     */
    public function getUserInfo(int $userId): array
    {
        /** @var User $user */
        $user = User::query()->select(['fio', 'phone', 'email', 'type'])
            ->where('id', $userId)
            ->first();

        return [
            'fio' => $user->fio,
            'phone' => $user->phone,
            'email' => $user->email,
        ];
    }

    public function getAllEmployeesWithDepartments(bool $isManagers = false): Collection
    {
        $query = $this->query
            ->select([
                'users.id', 'email', 'fio',
                'departments.id as department_id', 'departments.title as department_name',
                'positions.id as position_id', 'positions.title as position_title',
            ])
            ->where('users.is_blocked', false);
        if ($isManagers) {
            $query->where('positions.is_manager', true);
        }
        return $query->join('departments', 'departments.id', '=', 'users.department_id')
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('departments.priority')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllManagerWithDepartments(): Collection
    {
        return $this->query
            ->select(['users.id', 'email', 'fio', 'departments.id as department_id', 'departments.title as department_name'])
            ->where('positions.is_manager', true)
            ->join('departments', 'departments.id', '=', 'users.department_id')
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('departments.created_at')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getManagerWhereHasSalary(): Collection
    {
        return $this->query
            ->select(['users.*'])
            ->where('positions.is_manager', true)
            ->where('users.has_salary', true)
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllLeaderWithDepartments(): Collection
    {
        return $this->query
            ->select(['users.id', 'email', 'fio', 'departments.id as department_id', 'departments.title as department_name'])
            ->join('departments', 'departments.leader_user_id', '=', 'users.id')
            ->orderBy('departments.created_at')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllAnalyticsWithDepartments(): Collection
    {
        return $this->query
            ->select(['users.id', 'email', 'fio', 'departments.id as department_id', 'departments.title as department_name'])
            ->where('positions.is_analyst', true)
            ->join('departments', 'departments.id', '=', 'users.department_id')
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('departments.created_at')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllCurator(): Collection
    {
        return $this->query
            ->select(['users.id', 'email', 'fio'])
            ->where('users.is_blocked', false)
            ->where('positions.is_curator', true)
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllManagerLeadersWithDepartments(): Collection
    {
        return $this->query
            ->select([
                'users.id', 'email', 'fio', 'departments.id as department_id', 'departments.title as department_name'
            ])
            ->where('positions.is_manager', true)
            ->join('departments', 'departments.leader_user_id', '=', 'users.id')
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('departments.created_at')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllCuratorWithPeople(): Collection
    {
        return $this->query
            ->select(['users.id', 'email', 'fio'])
            ->with(['curatorPeople'])
            ->where('users.is_blocked', false)
            ->where('positions.is_curator', true)
            ->join('positions', 'positions.id', '=', 'users.position_id')
            ->orderBy('users.created_at')
            ->get();
    }
}
