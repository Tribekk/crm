<?php

namespace App\Service\Position;

use App\Http\Dto\Position\CreatePositionDto;
use App\Models\Position;
use App\Repository\Position\PositionRepository;
use App\Service\User\UserService;

class PositionService
{
    public function __construct(
        private readonly PositionRepository $positionRepository,
        private readonly UserService $userService
    )
    {
    }

    public function create(CreatePositionDto $dto): Position
    {
        // TODO: логирование
        return $this->positionRepository->create($dto);
    }

    public function update(Position $position, array $data): Position
    {
        if (!empty($data['leaderId'] ?? null)) {
            $this->userService->setLeader($position->leader_user_id, false);
            $this->userService->setLeader($data['leaderId'], true);
        }

        return $this->positionRepository->update($position, $data);
    }

    public function delete(Position $position): void
    {
        // TODO: логирование
        $this->positionRepository->delete($position);
    }
}
