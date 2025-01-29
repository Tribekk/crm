<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;
use Illuminate\Support\Facades\Auth;

class ChangeTaskTypeRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeTaskType', $this->route('task'));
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

        $dto->userId = Auth::user()->id;

        return $dto;
    }
}
