<?php

namespace App\Repository\Department;

use App\Http\Dto\Department\CreateDepartmentDto;
use App\Http\Dto\Department\UpdateDepartmentDto;
use App\Models\Department;
use App\Repository\BaseAbstract;

class DepartmentRepository extends BaseAbstract
{
    public function __construct(Department $department)
    {
        parent::__construct($department);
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
        $department->title = $dto->title;
        $department->save();

        return $department;
    }
}
