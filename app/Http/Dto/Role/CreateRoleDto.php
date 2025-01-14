<?php

namespace App\Http\Dto\Role;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Class CreateRoleDto
 *
 * @package App\Http\Dto\Role
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateRoleDto implements Arrayable
{
    use ArrayableDTO;

    public string $name;
    public array $permissions = [];
}
