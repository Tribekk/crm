<?php

namespace App\Modules\Tasks\Http\Requests;

class FinishTaskRequest extends TaskActionRequest
{
    protected function getActionName(): string
    {
        return 'finish';
    }
}
