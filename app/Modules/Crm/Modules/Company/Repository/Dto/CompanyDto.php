<?php

namespace App\Modules\Crm\Modules\Company\Repository\Dto;

use App\Http\Dto\Entity\EntityDto;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;

class CompanyDto
{
    public string|null $inn = null;
    public string|null $ogrn = null;
    public string|null $entity_id = null;
    public string|null $responsible_user_id = null;
    public string|null $user_id = null;
    public DealSourceType|null $source_type = null;
    public DealSourceChannel|null $source_channel = null;
    public string|null $source_agent_id = null;
    public string|null $source_agent_contact_id = null;
    public EntityDto $entity;
}
