<?php

namespace App\Repository\Position;

use App\Http\Dto\Position\CreatePositionDto;
use App\Models\Position;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;

class PositionRepository extends BaseAbstract
{
    public function __construct(Position $position)
    {
        parent::__construct($position);
    }

    public function all(): Collection
    {
        return $this->model
            ->orderBy('title')
            ->get();
    }

    public function create(CreatePositionDto $dto): Position
    {
        return $this->model->create((array) $dto);
    }

    public function update(Position $position, array $data): Position
    {
        $position->fill($data);
        $position->save();

        return $position;
    }

}
