<?php

namespace App\Crm\Modules\Base\Repository;

use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Support\Collection;

class UserRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return User::class;
    }

    public function getAllEmployeesWithDepartments(): Collection
    {
        return $this->getQuery()
            ->select(['users.id', 'email', 'fio', 'departments.id as department_id', 'departments.title as department_name'])
            ->where('users.type', UserTypeEnum::TYPE_EMPLOYEE)
            ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->orderBy('departments.created_at')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllLeaderWithDepartments(): Collection
    {
        return $this->getQuery()
            ->select(['users.id', 'email', 'fio', 'departments.id as department_id', 'departments.title as department_name'])
            ->where('users.type', UserTypeEnum::TYPE_EMPLOYEE)
            ->join('departments', 'departments.leader_user_id', '=', 'users.id')
            ->orderBy('departments.created_at')
            ->orderBy('users.created_at')
            ->get();
    }

    public function getAllAgents(): Collection
    {
        return $this->getQuery()
            ->select(['users.id', 'fio'])
            ->where('users.type', UserTypeEnum::TYPE_AGENT)
            ->orderBy('users.created_at')
            ->get();
    }
}
