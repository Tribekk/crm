<?php

declare(strict_types=1);

namespace App\Service\Auth\DTO;

class RegisterDTO
{
    /** @var string Email */
    public string $email;
    
    /** @var string Пароль */
    public string $password;
    
    /** @var string ФИО пользователя */
    public string $fio;
    
    /** @var string Телефон пользователя */
    public string $phone;
    
    /** @var string Тип пользователя */
    public string $type;
    
    /** @var null|string UTM метка - откуда пришел пользователь */
    public ?string $utm = null;
    public ?string $referrer = null;
    public ?string $phone_verify_at = null;
   
    /** @var null|string - домен, с которого регистрируется пользователь */
    public ?string $domain = null;
    
    /** @var null|string - хеш из реферальной ссылки */
    public ?string $ref = null;
}
