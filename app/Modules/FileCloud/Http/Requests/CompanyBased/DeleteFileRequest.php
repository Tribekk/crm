<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Helpers\Yo;
use App\Modules\FileCloud\Dto\CompanyBased\Request\FilePartialsDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class DeleteFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Yo::user()->id === $this->route('user');
    }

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
        $dto->fileName = $this->route('fileName');

        return $dto;
    }
}
