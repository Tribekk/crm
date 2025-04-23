<?php

namespace App\Modules\Analytics\Dto;

class SortDTO
{
    public function __construct(protected string|null $column = null, protected string|null $direction = null)
    {
    }

    /**
     * @return string|null
     */
    public function getColumn(): string|null
    {
        return $this->column;
    }

    /**
     * @return string
     */
    public function getDirection(): string
    {
        return $this->direction ?? 'asc';
    }

    /**
     * @return string
     */
    public function isAscDirection(): string
    {
        return $this->getDirection() === 'asc';
    }

    /**
     * @return bool
     */
    public function isEmpty(): bool
    {
        return empty($this->column);
    }
}
