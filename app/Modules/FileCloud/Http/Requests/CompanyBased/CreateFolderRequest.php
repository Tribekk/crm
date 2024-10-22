<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Helpers\Yo;
use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use Illuminate\Foundation\Http\FormRequest;

/**
 */
class CreateFolderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Yo::user()->id === $this->route('user');
    }

    public function rules(): array
    {
        return [];
    }

    public function transform(): DirectoryPartialsDto
    {
        $dto = new DirectoryPartialsDto();

        $dto->departmentId = $this->route('department');
        $dto->userId = $this->route('user');
        $dto->companyId = $this->route('company');
        $dto->folder = $this->get('folder');

        return $dto;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['company' => $this->route('company')]);
    }
}
