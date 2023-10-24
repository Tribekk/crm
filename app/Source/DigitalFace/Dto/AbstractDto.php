<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Dto;

/**
 * Class AbstractDto
 */
abstract class AbstractDto
{
    /**
     * @var string
     */
    protected string $inn;

    /**
     * @var array
     */
    protected array $data = [];

    /**
     * @param string $inn
     * @param array  $data
     */
    public function __construct(string $inn, array $data = [])
    {
        $this->inn = $inn;
        $this->setData($data);
    }

    /**
     * @return string
     */
    public function getInn(): string
    {
        return $this->inn;
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @param array $data
     *
     * @return void
     */
    protected function setData(array $data): void
    {
        $this->data = $data;
    }
}
