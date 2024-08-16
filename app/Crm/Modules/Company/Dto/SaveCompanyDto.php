<?php

namespace App\Crm\Modules\Company\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveCompanyDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $entity_id = null;
    public string $fullName;
    public string $inn;
    public string $ogrn;
    /**
     * @var string[]
     */
    public array $comments = [];
    /**
     * @var string[]
     */
    public array $warnings = [];
    /**
     * @var string[]
     */
    public array $tags = [];

    public string $currentUserId;
}
