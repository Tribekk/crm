<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DirectoryPartialsDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $departmentId = null;
    public ?string $userId = null;
    public ?string $companyId = null;
    public ?string $folder = null;
    public ?string $sortBy = null;
    public ?string $direction = null;

    public static function fromPath(string $path): static
    {
        $dto = new static();

        $partials = explode('/', trim($path, '/'));

        $dto->departmentId = $partials[0] ?? null;
        $dto->userId = $partials[1] ?? null;
        $dto->companyId = $partials[2] ?? null;
        $dto->folder = $partials[3] ?? null;

        return $dto;
    }

    public function toPath(): string
    {
        return 'file-cloud/company-based/' . $this->toRelativePath();
    }

    public function toRelativePath(): string
    {
        return implode('/', array_filter([$this->departmentId, $this->userId, $this->companyId, $this->folder]));
    }

    public function toCompanyPath(): string
    {
        return 'file-cloud/company-based/' . implode('/', array_filter([$this->departmentId, $this->userId, $this->companyId]));
    }

    public function isRoot(): bool
    {
        return count(array_filter([$this->departmentId, $this->userId, $this->companyId, $this->folder])) === 0;
    }

    public function isDepartmentDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId === null
            && $this->companyId === null
            && $this->folder === null;
    }

    public function isUserDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId !== null
            && $this->companyId === null
            && $this->folder === null;
    }

    public function isCompanyDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId !== null
            && $this->companyId !== null
            && $this->folder === null;
    }

    public function isCompanyFolderDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId !== null
            && $this->companyId !== null
            && $this->folder !== null;
    }

    public function isCreatedAtSort(): bool
    {
        return $this->sortBy === 'createdAt';
    }

    public function isAscSort(): bool
    {
        return $this->direction === 'asc';
    }
}
