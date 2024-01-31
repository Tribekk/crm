<?php

namespace App\Service\Bid\DTO;

class CompanyShareholderDto extends EntityDto
{
    /**
     * Является ли резидетном РФ
     *
     * @var bool
     */
    public bool $is_resident;
}
