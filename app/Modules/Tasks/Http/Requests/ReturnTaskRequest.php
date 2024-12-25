<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Helpers\Yo;
use App\Modules\Tasks\Dto\Request\ReturnTask\ReturnTaskDto;
use ClassTransformer\Hydrator;

class ReturnTaskRequest extends TaskActionRequest
{

    public function rules(): array
    {
        return [
            'targetUserId' => ['required', 'exists:users,id'],
            'message' => ['nullable', 'string'],
        ];
    }

    public function transform(): ReturnTaskDto
    {
        $dto = (new Hydrator())->create(ReturnTaskDto::class, $this->all());
        $dto->causerUserId = Yo::user()->id;

        return $dto;
    }

    protected function getActionName(): string
    {
        return 'return';
    }
}
