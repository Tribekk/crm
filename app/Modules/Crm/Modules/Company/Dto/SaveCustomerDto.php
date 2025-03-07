<?php

namespace App\Modules\Crm\Modules\Company\Dto;

use App\Http\Dto\Entity\EntityDirectorDto;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveCustomerDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $entityId;
    public string $fullName;
    public string $inn;
    public string $ogrn;
    public ?string $kpp;
    public ?string $contactEmail = null;
    public ?string $contactPhone = null;
    public ?string $bankBik = null;
    public ?string $bankAccountNumber = null;
    public ?string $bankName = null;
    public ?string $bankCorrespondentAccount = null;
    public EntityDirectorDto $director;
}
