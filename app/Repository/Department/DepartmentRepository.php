<?php

namespace App\Repository\Department;

use App\Http\Dto\Department\CreateDepartmentDto;
use App\Http\Dto\Department\UpdateDepartmentDto;
use App\Models\Department;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;

class DepartmentRepository extends BaseAbstract
{
    public function __construct(Department $department)
    {
        parent::__construct($department);
    }

    public function all(): Collection
    {
        return $this->model->load('leader')->all();
    }

    public function create(CreateDepartmentDto $dto): Department
    {
        $department = new Department();

        $department->title = $dto->title;
        $department->save();

        return $department;
    }

    public function update(Department $department, UpdateDepartmentDto $dto): Department
    {
        $department->title = $dto->title ?? $department->title;
        $department->leader_user_id = $dto->leaderId ?? $department->leader_user_id;
        $department->save();

        return $department;
    }

    public function find(string $id): ?Department
    {
        return $this->query->find($id);
    }

    /**
     * @return Collection<Department>
     */
    public function findAll(): Collection
    {
        return $this->query->get();
    }
}
