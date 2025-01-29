<?php

namespace App\Models\JSONStructures;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Class AbstractStructure
 *
 * @package App\Models\JSONStructures
 */
class AbstractStructure implements Arrayable
{
    /**  Место хранения перегружаемых данных.  */
    protected ?array $data = [];

    /**
     * AbstractStructure constructor.
     *
     * @param null|object|array $data
     */
    public function __construct(object|array|null $data)
    {
        if (!is_array($data)) {
            $data = (array)$data;
        }
        $this->data = $data;
    }

    /**
     * @param string $name
     *
     * @return bool
     */
    public function __isset(string $name)
    {
        return isset($this->data[$name]);
    }

    /**
     * @param string $name
     *
     * @return mixed
     */
    public function __get(string $name)
    {
        return $this->data[$name] ?? null;
    }

    /**
     * @param string $name
     * @param mixed  $value
     */
    public function __set(string $name, mixed $value): void
    {
        $this->data[$name] = $value;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return $this->data;
    }

    /**
     * @return object
     */
    public function toObject(): object
    {
        return (object)$this->data;
    }

    /**
     * @param array $data
     *
     * @return $this
     */
    public function merge(array $data)
    {
        $this->data = array_merge($this->data, $data);
        return $this;
    }

    /**
     * @param array $data
     *
     * @return $this
     */
    public function fill(array $data)
    {
        $this->data = $data;
        return $this;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->toJson();
    }

    /**
     * @return string
     */
    public function toJson(): string
    {
        return json_encode($this->data);
    }

}
