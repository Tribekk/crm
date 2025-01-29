<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Modules\Tasks\Dto\Request\ReturnTask\ReturnTaskDto;
use ClassTransformer\Hydrator;
use Illuminate\Support\Facades\Auth;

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
        $dto->causerUserId = Auth::user()->id;

        return $dto;
    }

    protected function getActionName(): string
    {
        return 'return';
    }
}
