<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Modules\FileCloud\Dto\CompanyBased\Request\CopyFilesDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use App\Modules\FileCloud\Dto\CompanyBased\Request\FilePartialsDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read array $sourceFiles
 * @property-read string $targetDirectory - целевая директория компании
 */
class CopyFilesRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = DirectoryPartialsDto::fromPath($this->targetDirectory);

        return $target->userId === Auth::user()->id;
    }

    public function rules(): array
    {
        return [
            'sourceFiles' => ['required', 'array'],
            'sourceFiles.*' => ['required', 'string', function ($attribute, $value, $fail) {
                $dto = FilePartialsDto::fromPath($value);
                if (!$dto->isCompanyDirectory() && !$dto->isCompanyFolderDirectory()) {
                    $fail('Не полный путь исходного файла: ' . $value);
                }
            }],
            'targetDirectory' => ['required', 'string', function ($attribute, $value, $fail) {
                $dto = DirectoryPartialsDto::fromPath($value);
                if (!$dto->isCompanyDirectory() && !$dto->isCompanyFolderDirectory()) {
                    $fail('Целевая директория не является директорией компании: ' . $value);
                }
            }],
        ];
    }

    public function transform(): CopyFilesDto
    {
        $dto = new CopyFilesDto();

        $dto->targetDirectory = DirectoryPartialsDto::fromPath($this->targetDirectory);
        foreach ($this->sourceFiles as $fileLocation) {
            $dto->sourceFiles[] = FilePartialsDto::fromPath($fileLocation);
        }

        return $dto;
    }
}
