<?php

namespace App\Modules\Tasks\Http\Requests;

class ReturnTaskRequest extends TaskActionRequest
{
    protected function getActionName(): string
    {
        return 'return';
    }
}
