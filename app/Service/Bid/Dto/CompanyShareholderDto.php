<?php

namespace App\Service\Bid\Dto;

class CompanyShareholderDto extends EntityDto
{
    /**
     * Является ли резидетном РФ
     *
     * @var bool
     */
    public bool $is_resident;
}
