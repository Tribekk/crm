<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Response;

use App\Models\Base\Traits\ArrayableDTO;

class FileItemDto extends LocationItemDto
{
    use ArrayableDTO;

    public function __construct(
        public string $id,
        public string $name,
        public string $extension
    )
    {
        parent::__construct($this->id, $this->name);
    }

}
