<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

class DownloadFileDto extends LocationPartialsDto
{
    public string $fileName;

    public function toPath(): string
    {
        return parent::toPath() . '/' . $this->fileName;
    }
}
