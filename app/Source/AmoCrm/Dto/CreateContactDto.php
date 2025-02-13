<?php

declare(strict_types=1);


namespace App\Source\AmoCrm\Dto;

/**
 * Class CreateContactDto
 *
 * @package App\Source\AmoCrm\Dto
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateContactDto
{
    public ?string $name = null;
    public ?string $responsible_user_id = null;
    public array $custom_fields_values = [];

    public function toArray(): array
    {
        $item = [];
        if (!empty($this->name)) {
            $item['name'] = $this->name;
        }
        if (!empty($this->responsible_user_id)) {
            $item['responsible_user_id'] = $this->responsible_user_id;
        }
        if (!empty($this->custom_fields_values)) {
            $item['custom_fields_values'] = $this->custom_fields_values;
        }
        return $item;
    }
}
