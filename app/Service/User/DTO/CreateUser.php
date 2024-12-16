<?php

declare(strict_types=1);

namespace App\Service\User\DTO;

class CreateUser
{
    public string $fio;
    public string $type;
    public string $email;
    public ?string $phone = null;
    public string $password;
    public ?string $ref = null;
    public ?array $roles;
}
