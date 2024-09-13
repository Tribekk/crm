<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

class UploadFileDto extends LocationPartialsDto
{
    public string $fileName;
    public string $content;

    public function toPath(): string
    {
        return parent::toPath() . '/' . $this->fileName;
    }
}
