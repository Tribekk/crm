<?php

namespace App\Events\Contracts;

use Illuminate\Database\Eloquent\Model;

interface ModelEventInterface
{
    public function getModel(): Model;
    public function getCausedById(): string;
}
