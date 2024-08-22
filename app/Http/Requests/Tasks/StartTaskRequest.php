<?php

namespace App\Http\Requests\Tasks;

use App\Models\Task;

class StartTaskRequest extends TaskActionRequest
{
    public function rules(): array
    {
        return [];
    }

    protected function getActionName(): string
    {
        return 'start';
    }
}
