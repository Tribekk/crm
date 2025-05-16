<?php

declare(strict_types=1);

namespace App\Repository;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;

/**
 * Class BaseAbstract
 *
 * @template T of Model
 * @package  App\Repository
 */
abstract class BaseAbstract
{
    /** @var null|Model */
    protected ?Model $model;

    /** @var QueryBuilder|EloquentBuilder */
    protected QueryBuilder|EloquentBuilder $query;

    /**
     * BaseAbstract constructor.
     *
     * @param Model $model
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->query = $model::query();
    }

    public function getQuery(): Builder
    {
        return $this->model::query();
    }

    /**
     * Создаёт новый экземпляр репозитория
     *
     * @return $this
     */
    public function newInstance(): static
    {
        return new static($this->model);
    }

    /**
     * @param Arrayable $dto
     *
     * @return Model
     */
    public function performCreate(Arrayable $dto): Model
    {
        $this->model->fill($dto->toArray())->save();
        return $this->model;
    }

    /**
     * @param Arrayable $dto
     * @param mixed     $value
     * @param string    $key
     *
     * @return void
     */
    public function performUpdate(Arrayable $dto, mixed $value, string $key = 'id'): void
    {
        $this->getQuery()->where($key, $value)->update($dto->toArray());
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function delete(Model $model): bool
    {
        try {
            return $model->delete();
        } catch (\Exception $exception) {
            dd($exception->getMessage());
            return false;
        }
    }

    public function deleteById(string $id): bool
    {
        try {
            $model = $this->model->find($id);
            return $model && $this->delete($model);
        } catch (\Exception $exception) {
            return false;
        }
    }
}
