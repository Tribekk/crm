<?php

namespace App\Modules\Crm\Modules\Base\Repository;

use App\Modules\Crm\Modules\Base\Repository\Contracts\UpdatableDtoInterface;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class AbstractRepository
{
    public function performCreate(Arrayable $dto): Model
    {
        $model = $this->getModel();
        $model->fill($dto->toArray())->save();

        return $model;
    }

    public function getModel(): Model
    {
        return new ($this->getModelClass());
    }

    abstract public function getModelClass(): string;

    public function performUpdateById(UpdatableDtoInterface $dto): void
    {
        #TODO: не должно быть хардкода поля id
        $this->getQuery()->where('id', $dto->getId())->update($dto->toPayload());
    }

    public function getQuery(): Builder
    {
        /** @var Model $model */
        $model = $this->getModelClass();

        return $model::query();
    }

    public function performDeleteById(mixed $id): void
    {
        $this->getQuery()->where('id', $id)->delete();
    }

    public function getAll(): Collection
    {
        return $this->getQuery()->get();
    }

    public function findByCriteria(array $where): ?Model
    {
        return $this->getQuery()->where($where)->first();
    }
}
