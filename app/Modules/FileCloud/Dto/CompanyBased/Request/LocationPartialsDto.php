<?php

namespace App\Modules\FileCloud\Dto\CompanyBased\Request;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class LocationPartialsDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $departmentId = null;
    public ?string $userId = null;
    public ?string $companyId = null;

    public function toPath(): string
    {
        return 'file-cloud/company-based/' . implode('/', array_filter([$this->departmentId, $this->userId, $this->companyId]));
    }

    public function isRoot(): bool
    {
        return count(array_filter([$this->departmentId, $this->userId, $this->companyId])) === 0;
    }

    public function isDepartmentDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId === null
            && $this->companyId === null;
    }

    public function isUserDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId !== null
            && $this->companyId === null;
    }

    public function isCompanyDirectory(): bool
    {
        return $this->departmentId !== null
            && $this->userId !== null
            && $this->companyId !== null;
    }
}
