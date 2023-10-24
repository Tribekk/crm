<?php

declare(strict_types=1);

namespace App\Service\User\DTO;

use App\Enums\UserTypeEnum;

class CreateUser
{
    public string $fio;
    public string $type;
    public string $email;
    public ?string $phone=null;
    public string $password;
    public ?string $utm = null;
    public ?string $domain = null;
    public ?string $phone_verify_at = null;
    public ?string $ref = null;
    public ?string $referrer = null;
    public ?bool $user_for_sign = false;
}
