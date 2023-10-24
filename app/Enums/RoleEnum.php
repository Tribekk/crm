<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class RoleEnum
 *
 * @method static RoleEnum ROLE_CURATOR() Куратор
 * @method static RoleEnum ROLE_ADMIN() Администратор
 * @method static RoleEnum ROLE_SUPER_ADMIN() Супер админ
 * @method static RoleEnum ROLE_BANK_SIGNER() Подписант со стороны банка
 *
 * @method static RoleEnum from($value)
 * 
 * @package App\Enums
 */
class RoleEnum extends Enum
{
    private const ROLE_CURATOR = 'curator';
    private const ROLE_ADMIN = 'admin';
    private const ROLE_SUPER_ADMIN = 'super-admin';
    private const ROLE_BANK_SIGNER = 'bank-signer';
}
