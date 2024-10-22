<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

use Illuminate\Support\Facades\File;

class UpdateFileDto extends FilePartialsDto
{
    public string $name;

    public function toNewPath(): string
    {
        $extension = File::extension($this->toPath());
        return 'file-cloud/company-based/' . $this->toDirectoryPath() . "/{$this->name}.{$extension}";
    }

    public function toDirectoryPath(): string
    {
        return implode('/', array_filter([$this->departmentId, $this->userId, $this->companyId, $this->folder]));
    }
}
