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
        return $this->model
            ->load(['leader', 'curators'])
            ->orderBy('created_at')
            ->get();
    }

    public function create(CreateDepartmentDto $dto): Department
    {
        $department = new Department();

        $department->title = $dto->title;
        $department->save();

        return $department;
    }

    public function update(Department $department, array $data): Department
    {
        $department->title = $data['title'] ?? $department->title;
        if (array_key_exists('leaderId', $data)) {
            $department->leader_user_id = $data['leaderId'];
        }
        if (array_key_exists('curators', $data)) {
            $department->curators()->sync(collect($data['curators'] ?? [])->pluck('id')->toArray());
        }
        if (array_key_exists('isManagers', $data)) {
            $department->is_managers = $data['isManagers'];
        }
        if (array_key_exists('isAnalysts', $data)) {
            $department->is_analysts = $data['isAnalysts'];
        }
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
