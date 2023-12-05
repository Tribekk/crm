<?php

namespace Modules\Monitoring\Service\Handlers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Class DadataCheck
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class DadataCheck
{
    public static function handle()
    {
        $request = Http::timeout(2)
            ->withHeaders([
                'Authorization' => 'Token ' . config('dadata.token'),
                'X-Secret' => config('dadata.secret'),
            ])
            ->retry(2)
            ->send(
                'GET',
                'https://dadata.ru/api/v2/profile/balance'
            );
        $response = $request->json();
        if ($response['balance'] > 3_000) {
            return [
                'title' => 'Баланс Дадата',
                'status' => ServiceStateEnum::STATUS_OK,
                'description' => 'Баланс ' . $response['balance'],
            ];
        }
        
        return [
            'title' => 'Баланс Дадата',
            'status' => ServiceStateEnum::STATUS_ERROR,
            'description' => 'Баланс ' . $response['balance'],
        ];
    }
}
