<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Modules\FileCloud\Dto\CompanyBased\Request\CopyDirectoryDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read string $sourceDirectory - исходная директория компании
 * @property-read string $targetDirectory - целевая директория сотрудника
 */
class CopyDirectoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = DirectoryPartialsDto::fromPath($this->targetDirectory);

        return $target->userId === Auth::user()->id;
    }

    public function rules(): array
    {
        return [
            'sourceDirectory' => ['required', 'string', function ($attribute, $value, $fail) {
                $dto = DirectoryPartialsDto::fromPath($value);
                if (!$dto->isCompanyDirectory()) {
                    $fail('Исходная директория не является директорией компании: ' . $value);
                }
            }],
            'targetDirectory' => ['required', 'string', function ($attribute, $value, $fail) {
                $dto = DirectoryPartialsDto::fromPath($value);
                if (!$dto->isUserDirectory()) {
                    $fail('Целевая директория не является директорией сотрудника: ' . $value);
                }
            }],
        ];
    }

    public function transform(): CopyDirectoryDto
    {
        $dto = new CopyDirectoryDto();

        $dto->source = DirectoryPartialsDto::fromPath($this->sourceDirectory);
        $dto->target = DirectoryPartialsDto::fromPath($this->targetDirectory);

        return $dto;
    }
}
