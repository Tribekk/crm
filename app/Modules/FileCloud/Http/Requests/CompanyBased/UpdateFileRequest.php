<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Helpers\Yo;
use App\Modules\FileCloud\Dto\CompanyBased\Request\UpdateFileDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\UploadFileDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * @property-read String $name
 */
class UpdateFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Yo::user()->id === $this->route('user');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
        ];
    }

    public function transform(): UpdateFileDto
    {
        $dto = new UpdateFileDto();

        $dto->departmentId = $this->route('department');
        $dto->userId = $this->route('user');
        $dto->companyId = $this->route('company');
        $dto->folder = $this->get('folder');
        $dto->fileName = $this->route('fileName');
        $dto->name = $this->name;

        return $dto;
    }
}
