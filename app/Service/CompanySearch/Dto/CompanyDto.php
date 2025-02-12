<?php

namespace App\Service\CompanySearch\Dto;

use App\Enums\CompanySourceEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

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
    /** @var Collection<FounderDto> $founders */
    public Collection $founders;
    public CompanySourceEnum $source;
    public bool $hasPaidDeal = false;
    public string $id;
}
