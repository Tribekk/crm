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
        $folders = [];
        for ($i = 3; $i < count($partials) - 1; $i++) {
            $folders[] = $partials[$i];
        }
        $dto->folder = implode('/', $folders);
        $dto->fileName = $partials[count($partials) - 1] ?? null;

        return $dto;
    }

    public function toRelativePath(): string
    {
        return parent::toRelativePath() . '/' . $this->fileName;
    }
}
