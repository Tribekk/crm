<?php

declare(strict_types=1);

namespace App\Models\Base;

use App\Exceptions\AttributeNotFoundException;

/**
 * Class Anonymous
 *
 * @package App\Models\Base
 * @author  yzen.dev
 */
class Anonymous
{
    /**  Место хранения перегружаемых данных.  */
    protected array $data = [];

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
     * @param mixed  $value
     */
    public function __set(string $name, mixed $value): void
    {
        $this->data[$name] = $value;
    }

    /**
     * @param string $name
     *
     * @return mixed
     * @throws \App\Exceptions\AttributeNotFoundException
     */
    public function __get(string $name): mixed
    {
        if (array_key_exists($name, $this->data)) {
            return $this->data[$name];
        }

        $trace = debug_backtrace();

        throw new AttributeNotFoundException(
            'Неопределенный параметр: ' . $name .
            ' в файле ' . $trace[0]['file'] .
            ' на строке ' . $trace[0]['line'],
            E_USER_NOTICE
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return $this->data;
    }

}
