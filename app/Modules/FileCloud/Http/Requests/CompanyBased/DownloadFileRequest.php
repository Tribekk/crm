<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Modules\FileCloud\Dto\CompanyBased\Request\FilePartialsDto;
use Illuminate\Foundation\Http\FormRequest;

class DownloadFileRequest extends FormRequest
{
    public function rules(): array
    {
        return [];
    }

    public function transform(): FilePartialsDto
    {
        $dto = new FilePartialsDto();

        $dto->departmentId = $this->route('department');
        $dto->userId = $this->route('user');
        $dto->companyId = $this->route('company');
        $dto->folder = $this->get('folder');
        $dto->fileName = $this->route('fileName');

        return $dto;
    }
}
