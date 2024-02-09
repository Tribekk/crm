<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class RoleEnum
 *
 * @method static RoleEnum ROLE_SUPER_ADMIN() Администратор+
 * @method static RoleEnum ROLE_ADMIN() Администратор
 * @method static RoleEnum ROLE_AGENT() Агент
 * @method static RoleEnum ROLE_MANAGER() Менеджер по заявке
 *
 * @method static RoleEnum from($value)
 *
 * @package App\Enums
 */
class RoleEnum extends Enum
{
    private const ROLE_SUPER_ADMIN = 'super-admin';
    private const ROLE_ADMIN = 'admin';
    private const ROLE_AGENT = 'agent';
    private const ROLE_MANAGER = 'manager';
}
