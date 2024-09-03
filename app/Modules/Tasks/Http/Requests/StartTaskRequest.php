<?php

namespace App\Modules\Tasks\Http\Requests;

class StartTaskRequest extends TaskActionRequest
{
    public function rules(): array
    {
        return [
            'message' => ['nullable', 'string'],
        ];
    }

    protected function getActionName(): string
    {
        return 'start';
    }
}
