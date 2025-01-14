<?php

namespace App\Models;

use Carbon\Carbon;

/**
 * @property int         $id                ID
 * @property string      $name              Наименование
 * @property string      $guard_name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $section
 */
class Permission extends \Spatie\Permission\Models\Permission
{

}
