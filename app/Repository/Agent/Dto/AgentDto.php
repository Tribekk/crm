<?php

declare(strict_types=1);

namespace App\Repository\Agent\Dto;

class AgentDto
{
    public string|null $position;
    public string|null $last_name;
    public string|null $first_name;
    public string|null $middle_name;
    public string|null $birth_date;
    public string|null $entity_id = null;
}
