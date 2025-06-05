<?php

declare(strict_types=1);

namespace App\Service\User\DTO;

class UpdateUser
{
    public string $lastName;
    public string $firstName;
    public ?string $middleName;
    public string $email;
    public ?string $timezone;
    public ?string $phone;
    public ?string $password = null;
    public ?string $departmentId = null;
    public ?string $positionId = null;
    public ?bool $isSeniority = false;
    public ?bool $hasSalary = false;
    public string|null $dateEmployment = null;
    public string|null $dateDismissal = null;
    public string|null $curatorId = null;
    public array $sipuniChannels = [];
    public string|null $sipuniName = null;
    public string|null $sipuniShortNumber = null;
    public UpdateUserMailSetting|null $mailSetting = null;
}
