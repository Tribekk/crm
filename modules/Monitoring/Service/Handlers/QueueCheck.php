<?php

namespace Modules\Monitoring\Service\Handlers;

/**
 * Class CheckDbState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class QueueCheck
{
    public static function handle()
    {
       
        return [
            'status' => ServiceStateEnum::STATUS_ERROR,
        ];
    }
}
