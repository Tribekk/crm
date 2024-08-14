<?php

namespace App\Crm\Modules\Base\Repository\Contracts;

interface UpdatableDtoInterface
{
    public function getId(): mixed;

    public function toPayload(): array;
}
