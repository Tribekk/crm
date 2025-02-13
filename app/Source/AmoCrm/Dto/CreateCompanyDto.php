<?php

declare(strict_types=1);

namespace App\Source\AmoCrm\Dto;

class CreateCompanyDto
{
    public ?string $name = null;
    public $responsible_user_id = null;
    public ?array $custom_fields_values = null;
    public ?array $embedded = null;
}
