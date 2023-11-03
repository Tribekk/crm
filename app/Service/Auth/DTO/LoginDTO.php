<?php

declare(strict_types=1);

namespace App\Service\Auth\DTO;

/**
 * Class LoginDTO
 *
 * @package App\Service\Auth\DTO
 */
class LoginDTO
{
    /** @var string Email */
    public string $email;
    
    /** @var string Пароль */
    public string $password;
    
    
}
