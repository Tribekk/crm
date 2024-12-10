<?php

declare(strict_types=1);


namespace App\Source\Amocrm\Dto;

/**
 * Class CreateLeadDto
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CreateCompanyDto
{
    /** @var null|string Название сделки. */
    public ?string $name = null;
    public $responsible_user_id = null;


    /** @var array<CustomFieldDto> Массив, содержащий информацию по дополнительным полям, заданным для данной сделки. */
    public ?array $custom_fields_values = null;
    public ?array $embedded = null;
}
