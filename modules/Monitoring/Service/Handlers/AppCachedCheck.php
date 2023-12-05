<?php

namespace Modules\Monitoring\Service\Handlers;

use function \count;

/**
 * Class AppCachedCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class AppCachedCheck
{
    public static function handle()
    {
        $status = ServiceStateEnum::STATUS_OK;
        $items = [];
        if (!app()->configurationIsCached()) {
            $status = ServiceStateEnum::STATUS_ERROR;
            $items[] = [
                'title' => 'Конфигурационный файл',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'Не за кеширован',
            ];
        }
        if (!app()->routesAreCached()) {
            $status = ServiceStateEnum::STATUS_ERROR;
            $items[] = [
                'title' => 'Роуты',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'Не за кешированы',
            ];
        }
        if (!app()->eventsAreCached()) {
            $status = ServiceStateEnum::STATUS_ERROR;
            $items[] = [
                'title' => 'События',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'Не за кешированы',
            ];
        }
        
        return [
            'title' => 'Оптимизация',
            'status' => $status,
            'items' => $items,
        ];
    }
}
