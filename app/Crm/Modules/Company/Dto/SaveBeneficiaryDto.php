<?php

namespace App\Crm\Modules\Company\Dto;

use App\Http\Dto\Entity\EntityDirectorDto;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveBeneficiaryDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $entityId;
    public string $fullName;
    public string $inn;
    public string $ogrn;
    public ?string $kpp;
}
