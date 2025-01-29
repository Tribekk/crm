<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read UploadedFile $file
 */
class CreateCompanyFolderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()->id === $this->route('user');
    }

    public function rules(): array
    {
        return [
            'company' => ['required', 'exists:crm_companies,id'],
        ];
    }

    public function transform(): DirectoryPartialsDto
    {
        $dto = new DirectoryPartialsDto();

        $dto->departmentId = $this->route('department');
        $dto->userId = $this->route('user');
        $dto->companyId = $this->route('company');

        return $dto;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['company' => $this->route('company')]);
    }
}
