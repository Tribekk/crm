<?php

namespace App\Crm\Modules\Base\Repository;

use App\Models\User;
use Illuminate\Support\Collection;

class UserRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return User::class;
    }

    public function getAllWithDepartments(): Collection
    {
        return $this->getQuery()->with('department')->get();
    }
}
