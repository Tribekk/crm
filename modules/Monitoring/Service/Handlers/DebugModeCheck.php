<?php

namespace Modules\Monitoring\Service\Handlers;

/**
 * Class CheckDbState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class DebugModeCheck
{
    public static function handle()
    {
        return [
            'title' => 'Debug mode',
            'status' => !config('app.debug') ? ServiceStateEnum::STATUS_OK : ServiceStateEnum::STATUS_ERROR,
        ];
    }
}
