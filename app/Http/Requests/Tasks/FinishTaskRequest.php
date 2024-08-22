<?php

namespace App\Http\Requests\Tasks;

class FinishTaskRequest extends TaskActionRequest
{
    protected function getActionName(): string
    {
        return 'finish';
    }
}
