<?php

namespace Modules\Monitoring\Service\Handlers;

/**
 * Class CryptoProCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CryptoProCheck
{
    public static function handle()
    {
        try {
            ob_start();
            exec(config('ecp.cryptcp.bin'), $output, $exitCode);
            ob_end_clean();
            
            
            if ($exitCode === 127) {
                return [
                    'title' => 'КриптоПро',
                    'status' => ServiceStateEnum::STATUS_ERROR,
                    'description' => 'Не обнаружен модуль',
                ];
            }
            return [
                'title' => 'КриптоПро',
                'status' => ServiceStateEnum::STATUS_OK,
            ];
        } catch (\Exception $exception) {
            return [
                'title' => 'КриптоПро',
                'status' => ServiceStateEnum::STATUS_ERROR,
                'description' => 'Не обнаружен модуль',
            ];
        }
    }
}
