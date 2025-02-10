<?php

namespace App\Service\CompanySearch\Dto;

use App\Enums\CompanySourceEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CompanyDto implements Arrayable
{
    use ArrayableDTO;

    public string $inn;
    public string|null $kpp;
    public string|null $ogrn;
    public string|null $fullName;
    public string|null $shortName;
    public string|null $address;
    public string|null $registrationDate;
    public DirectorDto|null $director;
    public CompanySourceEnum $source;
    public string $id;
}
