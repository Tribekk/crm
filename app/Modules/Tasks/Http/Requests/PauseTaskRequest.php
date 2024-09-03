<?php

namespace App\Modules\Tasks\Http\Requests;

class PauseTaskRequest extends TaskActionRequest
{
    protected function getActionName(): string
    {
        return 'pause';
    }
}
