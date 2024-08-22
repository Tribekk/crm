<?php

namespace App\Http\Requests\Tasks;

class ReturnTaskRequest extends TaskActionRequest
{
    protected function getActionName(): string
    {
        return 'return';
    }
}
