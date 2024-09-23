<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CopyFilesDto implements Arrayable
{
    use ArrayableDTO;

    /** @var FilePartialsDto[] */
    public array $sourceFiles = [];
    public DirectoryPartialsDto $targetDirectory;
}
