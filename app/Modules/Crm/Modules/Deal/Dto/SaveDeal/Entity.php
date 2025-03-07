<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Entity implements Arrayable
{
    use ArrayableDTO;

    public ?string $id;
    public string $inn;
    public string $ogrn;
    public ?string $kpp;
    public string $fullName;
    public ?string $contactEmail = null;
    public ?string $contactPhone = null;
    public ?string $contactSite = null;
    public array $contacts = [];
    public ?string $bankBik = null;
    public ?string $bankAccountNumber = null;
    public ?string $bankName = null;
    public ?string $bankCorrespondentAccount = null;
    public Director $director;
    public array $founders = [];
}
