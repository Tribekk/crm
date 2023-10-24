<?php

declare(strict_types=1);

namespace App\Service\User\DTO;

class CreateAdminUser
{
    public string $fio;
    public string $email;
    public ?string $phone;
    public string $password;
    public ?array $roles;
}
