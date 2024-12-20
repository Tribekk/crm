<?php

namespace App\Service\Department;

use App\Http\Dto\Department\CreateDepartmentDto;
use App\Http\Dto\Department\UpdateDepartmentDto;
use App\Models\Department;
use App\Repository\Department\DepartmentRepository;
use App\Service\User\UserService;

class DepartmentService
{
    public function __construct(
        private readonly DepartmentRepository $departmentRepository,
        private readonly UserService $userService
    )
    {
    }

    public function create(CreateDepartmentDto $dto): Department
    {
        # TODO: логирование
        return $this->departmentRepository->create($dto);
    }

    public function update(Department $department, UpdateDepartmentDto $dto): Department
    {
        # TODO: логирование
        $this->userService->setLeader($department->leader_user_id, false);
        $this->userService->setLeader($dto->leaderId, true);
        return $this->departmentRepository->update($department, $dto);
    }

    public function delete(Department $department): void
    {
        # TODO: логирование
        $this->departmentRepository->delete($department);
    }
}
