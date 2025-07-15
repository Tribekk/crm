<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu\Dto;

use App\Source\EgrulItsoftRu\Dto\DirectorDto\DirectorDto;
use App\Source\EgrulItsoftRu\Dto\FounderDto\FounderDto;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CompanyDto
{
    public string $status;
    public string|null $egrulStatusName = null;
    public string|null $legalForm = null;
    public string|null $fullName;
    public string|null $shortName;
    public string|null $inn;
    public string|null $ogrn;
    public string|null $kpp = null;
    public string|null $okopf = null;
    public string|null $okved = null;
    public string|null $okvedDescription = null;
    public Carbon|null $registrationDate = null;
    public Carbon|null $dateEnd = null;
    public string|null $address = null;
    public string|null $regionCode = null;
    public string|null $contactPhone = null;
    public string|null $contactEmail = null;

    /** @var Collection<DirectorDto> */
    public Collection $directors;
    /** @var Collection<FounderDto> */
    public Collection $founders;

    public function __construct()
    {
        $this->directors = new Collection();
        $this->founders = new Collection();
    }
}
