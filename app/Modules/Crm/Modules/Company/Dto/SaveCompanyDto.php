<?php

namespace App\Modules\Crm\Modules\Company\Dto;

use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class SaveCompanyDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $entityId = null;
    public string $fullName;
    public string $inn;
    public string $ogrn;
    public ?string $sourceType = null;
    public ?string $sourceChannel = null;
    public ?string $sourceAgentId = null;
    public ?string $sourceAgentContactId = null;
    public ?string $contactEmail = null;
    public ?string $contactPhone = null;
    public ?string $contactSite = null;
    public array $contacts = [];
    public array $warnings = [];
    public array $tags = [];
    public string $responsibleUserId;
    public ?string $bankBik = null;
    public ?string $bankAccountNumber = null;
    public ?string $bankName = null;
    public ?string $bankCorrespondentAccount = null;

    public string $currentUserId;
    public EntityDirectorDto|null $director = null;
    /** @var Collection<EntityFounderDto> $founders */
    public Collection $founders;

    public function __construct()
    {
        $this->founders = new Collection();
    }
}
