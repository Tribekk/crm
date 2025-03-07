<?php

namespace App\Modules\Crm\Enums;

interface DealState
{
    public function getColor(): string;

    public function getTitle(): string;
}
