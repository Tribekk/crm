<?php

namespace App\Service\Bid\Anketa\Fields\Helpers;

use RuntimeException;

class FieldKey
{
    public function __construct(protected array $field)
    {
    }

    /**
     * @param array $field
     *
     * @return self
     */
    public static function from(array $field): self
    {
        return new self($field);
    }

    /**
     * @return string
     */
    public function toKey(): string
    {
        if (isset($this->field['name'])) {
            return $this->field['name'];
        }

        if (isset($this->field['quarter']) && isset($this->field['year'])) {
            return sprintf('%s.%s', $this->field['quarter'], $this->field['year']);
        }

        throw new RuntimeException('Не удалось определить ключ для поля ' . json_encode($this->field));
    }

}
