<?php

namespace Modules\Monitoring\Service\Handlers;

use Illuminate\Support\Facades\Redis;

/**
 * Class RedisCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class RedisCheck
{
    public static function handle()
    {
        try {
            $response = Redis::ping();
        } catch (\Exception) {
            return [
                'title' => 'Redis',
                'status' => ServiceStateEnum::STATUS_ERROR,
            ];
        }
        
        if ($response === false) {
            return [
                'title' => 'Redis',
                'status' => ServiceStateEnum::STATUS_ERROR,
            ];
        }
        
        return [
            'title' => 'Redis',
            'status' => ServiceStateEnum::STATUS_OK,
        ];
    }
}
