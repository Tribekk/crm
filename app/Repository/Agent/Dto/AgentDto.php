<?php

declare(strict_types=1);

namespace App\Repository\Agent\Dto;

use App\Enums\AgentCategoryEnum;
use App\Enums\PartnerTypeEnum;
use App\Enums\PlatformEnum;

class AgentDto
{
    public PartnerTypeEnum $type = PartnerTypeEnum::FL;
    public PlatformEnum|null $platform = null;
    public AgentCategoryEnum|null $category = null;
    public string|null $position = null;
    public string|null $name = null;
    public string|null $last_name = null;
    public string|null $first_name = null;
    public string|null $middle_name = null;
    public string|null $birth_date = null;
    public string|null $contact_email = null;
    public string|null $contact_phone = null;
    public string|null $contact_site = null;
    public string|null $entity_id = null;
    public array $managers = [];
    public array $entities = [];
}
