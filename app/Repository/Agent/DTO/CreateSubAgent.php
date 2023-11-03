<?php

declare(strict_types=1);

namespace App\Repository\Agent\DTO;

/**
 * Class CreateSubAgent
 * ДТО для создания суб-агента
 *
 * @package App\Repository\Agent\DTO
 */
class CreateSubAgent
{
    public string $fio;
    public ?string $phone = null;
    public string $email;
    public string $password;
    public int $accessType;
    public bool $hasCreateBid;
    public bool $hasRewardEdit;
    public bool $hasSetEmployeeToBid;
    public string $type;
}
