<?php

namespace App\Modules\FileCloud\Http\Requests\CompanyBased;

use App\Modules\FileCloud\Dto\CompanyBased\Request\ListContentDto;
use Illuminate\Foundation\Http\FormRequest;

class ListContentRequest extends FormRequest
{
    public function rules(): array
    {
        return [];
    }

    public function transform(): ListContentDto
    {
        $dto = new ListContentDto();

        $dto->departmentId = $this->route('department');
        $dto->userId = $this->route('user');
        $dto->companyId = $this->route('company');
        $dto->folder = $this->get('folder');
        $dto->sortBy = $this->get('sortBy');
        $dto->direction = $this->get('direction');

        return $dto;
    }
}
