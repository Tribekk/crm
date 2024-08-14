<?php

namespace App\Crm\Modules\Base\Repository;

use App\Models\User;

class UserRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return User::class;
    }
}
