<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

use App\Models\Base\Traits\ArrayableDTO;

class FilePartialsDto extends DirectoryPartialsDto
{
    use ArrayableDTO;

    public string $fileName;

    public static function fromPath(string $path): static
    {
        $dto = new static();

        $partials = explode('/', trim($path, '/'));

        $dto->departmentId = $partials[0] ?? null;
        $dto->userId = $partials[1] ?? null;
        $dto->companyId = $partials[2] ?? null;
        $dto->fileName = $partials[3] ?? null;

        return $dto;
    }

    public function toRelativePath(): string
    {
        return parent::toRelativePath() . '/' . $this->fileName;
    }
}
