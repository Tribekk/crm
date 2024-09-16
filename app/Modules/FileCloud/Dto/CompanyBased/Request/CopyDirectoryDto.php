<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CopyDirectoryDto implements Arrayable
{
    use ArrayableDTO;

    /** @var DirectoryPartialsDto Исходния директория компании */
    public DirectoryPartialsDto $source;
    /** @var DirectoryPartialsDto Целевая директория сотрудника */
    public DirectoryPartialsDto $target;
}
