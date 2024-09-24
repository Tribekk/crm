<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Helpers\Yo;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;

class ChangeTaskTypeRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Yo::user()->can('changeTaskType', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'typeId' => ['required', 'string', 'exists:task_types,id'],
        ];
    }

    public function getTransformerClass(): string
    {
        return ChangeTypeDto::class;
    }

    public function transform(): ChangeTypeDto
    {
        /** @var ChangeTypeDto $dto */
        $dto = parent::transform();

        $dto->userId = Yo::user()->id;

        return $dto;
    }
}
