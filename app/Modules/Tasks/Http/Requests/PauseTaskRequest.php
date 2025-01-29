<?php

namespace App\Modules\Tasks\Http\Requests;

class PauseTaskRequest extends TaskActionRequest
{
    public function rules(): array
    {
        return [
            'message' => ['nullable', 'string'],
        ];
    }

    protected function getActionName(): string
    {
        return 'pause';
    }
}
