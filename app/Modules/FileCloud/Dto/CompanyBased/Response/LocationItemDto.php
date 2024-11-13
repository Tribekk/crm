<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Response;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class LocationItemDto implements Arrayable
{
    use ArrayableDTO;

    public int $lastModified = 0;

    public function __construct(
        public string $id,
        public string $name,
    )
    {
    }

}
