<?php

namespace App\Repository\Bid\Documents\DTO;

/**
 *
 */
class BidFileDTO
{
    /** @var string Алиас */
    public string $name;

    /** @var string Наименование */
    public string $title;

    /** @var string Дата загрузки */
    public string $createdAt;

    /**
     * Приведение данных к DTO
     *
     * @param array $args
     *
     * @return void
     */
    public function transform(array $args): void
    {
        $this->name = $args['name'];
        $this->title = $args['title'];
        $this->createdAt = $args['created_at'];
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
