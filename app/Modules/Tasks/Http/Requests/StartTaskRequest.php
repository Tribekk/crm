<?php

namespace App\Modules\Tasks\Http\Requests;

use Illuminate\Support\Facades\Auth;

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
