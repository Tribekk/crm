<?php

namespace App\Service\Bid\DTO;

class PersonShareholderDto extends PersonDto
{
    /**
     * Является ли резидетном РФ
     *
     * @var bool
     */
    public bool $is_resident;
}
