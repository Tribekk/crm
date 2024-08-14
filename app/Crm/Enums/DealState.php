<?php

namespace App\Crm\Enums;

interface DealState
{
    public function getColor(): string;

    public function getTitle(): string;
}
