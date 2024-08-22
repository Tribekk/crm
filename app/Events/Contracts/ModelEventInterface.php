<?php

namespace App\Events\Contracts;

use Illuminate\Database\Eloquent\Model;

interface ModelEventInterface
{
    public function getModel(): Model;

    /** Пользователь, который инициировал событие */
    public function getCausedById(): string;
}
