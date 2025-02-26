<?php

declare(strict_types=1);

namespace App\Source\AmoCrm\Dto;

class CreateContactDto
{
    public ?string $name = null;
    public ?string $responsible_user_id = null;
    public array $custom_fields_values = [];
}
