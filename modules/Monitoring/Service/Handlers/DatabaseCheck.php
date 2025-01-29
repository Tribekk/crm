<?php

namespace Modules\Monitoring\Service\Handlers;

use Exception;
use Illuminate\Support\Facades\DB;

/**
 * Class CheckDbState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class DatabaseCheck
{
    public static function handle()
    {
        try {
            DB::connection()->getPDO();
            if (DB::connection()->getDatabaseName()) {
                return [
                    'title' => 'БД',
                    'status' => ServiceStateEnum::STATUS_OK,
                ];
            }
        } catch (Exception $e) {
        }
        return [
            'title' => 'БД',
            'status' => ServiceStateEnum::STATUS_ERROR,
        ];
    }
}
