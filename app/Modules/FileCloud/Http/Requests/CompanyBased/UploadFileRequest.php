<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Helpers\Yo;
use App\Modules\FileCloud\Dto\CompanyBased\Request\UploadFileDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * @property-read UploadedFile $file
 */
class UploadFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Yo::user()->id === $this->route('user');
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:20000'],
        ];
    }

    public function transform(): UploadFileDto
    {
        $dto = new UploadFileDto();

        $dto->departmentId = $this->route('department');
        $dto->userId = $this->route('user');
        $dto->companyId = $this->route('company');
        $dto->folder = $this->get('folder');
        $dto->fileName = $this->file->getClientOriginalName();
        $dto->content = $this->file->getContent();

        return $dto;
    }
}
