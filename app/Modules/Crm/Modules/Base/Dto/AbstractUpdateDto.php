<?php

namespace App\Modules\Crm\Modules\Base\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Crm\Modules\Base\Repository\Contracts\UpdatableDtoInterface;
use Illuminate\Contracts\Support\Arrayable;

class AbstractUpdateDto implements Arrayable, UpdatableDtoInterface
{
    use ArrayableDTO;

    public mixed $id;

    public function toPayload(): array
    {
        return array_filter(get_object_vars($this), function ($key) {
            # TODO: не должно быть хардкода
            return $key !== 'id';
        }, ARRAY_FILTER_USE_KEY);
    }

    public function getId(): mixed
    {
        return $this->id;
    }
}
