<?php

declare(strict_types=1);

namespace App\Repository\Agent\DTO;

class UpdateSubAgent
{
    public string $fio;
    public ?string $phone = null;
    public string $email;
    public ?string $password;
    public int $accessType;
    public bool $hasCreateBid;
    public bool $hasRewardEdit;
    public bool $hasSetEmployeeToBid;
}
