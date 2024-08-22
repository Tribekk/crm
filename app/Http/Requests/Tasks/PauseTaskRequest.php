<?php

namespace App\Http\Requests\Tasks;

class PauseTaskRequest extends TaskActionRequest
{
    protected function getActionName(): string
    {
        return 'pause';
    }
}
