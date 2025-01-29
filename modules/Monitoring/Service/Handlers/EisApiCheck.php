<?php

namespace Modules\Monitoring\Service\Handlers;

use Exception;
use Illuminate\Support\Facades\Http;

/**
 * Class EisApiCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class EisApiCheck
{
    public static function handle()
    {
        try {
            $request = Http::timeout(2)
                ->retry(2)
                ->send(
                    'GET',
                    config('tagim.url') . config('tagim.method_purchase_find') . '?purchase=0373100056521000008'
                );

            if (!$request->successful()) {
                return [
                    'title' => 'API yorobot',
                    'status' => ServiceStateEnum::STATUS_ERROR,
                    'description' => 'API ' . config('tagim.url') . ' не отвечает.',
                ];
            }
            return [
                'title' => 'API yorobot',
                'status' => ServiceStateEnum::STATUS_OK,
            ];
        } catch (Exception $exception) {
            return [
                'title' => 'API yorobot',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'API ' . config('tagim.url') . ' не отвечает.',
            ];
        }
    }
}
