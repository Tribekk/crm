<?php

namespace Modules\Monitoring\Service\Handlers;

use Carbon\Carbon;
use App\Models\BankConfig;
use Illuminate\Support\Facades\Lang;

/**
 * Class CheckDbState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CertificateCheck
{
    public static function handle()
    {
        $results = [];
        
        $hosts = BankConfig::enabled()->get()->pluck('host')->toArray();
        $hosts = array_merge(
            [
                'https://lk.yofin.ru',
                'https://git.tag24.ru',
                'https://eis.yorobot.ru',
            ],
            $hosts
        );
        $status = ServiceStateEnum::STATUS_OK;
        $items = [];
        foreach ($hosts as $host) {
            $ssl = self::checkDomain($host);
            
            if ($ssl['status'] === ServiceStateEnum::STATUS_ERROR) {
                $status = ServiceStateEnum::STATUS_ERROR;
            }
            $items[] = [
                'title' => $host,
                'status' => $ssl['status'],
                'description' => 'Истекает через ' . $ssl['diff'] . ' ' . Lang::choice('messages.days', $ssl['diff']),
            ];
        }
        
        return [
            'title' => 'SSL Сертификаты',
            'status' => $status,
            'items' => $items,
        ];
    }
    
    public static function checkDomain($domain)
    {
        $ssl = self::getSsl($domain);
        $diff = Carbon::parse($ssl['validTo_time_t'])->diffInDays();
        $status = ServiceStateEnum::STATUS_OK;
        if ($diff < 7) {
            $status = ServiceStateEnum::STATUS_ERROR;
        }
        return [
            'status' => $status,
            'diff' => $diff,
        ];
    }
    
    public static function getSsl($domain)
    {
        $orignal_parse = parse_url($domain, PHP_URL_HOST);
        $get = stream_context_create(["ssl" => ["capture_peer_cert" => true]]);
        $read = stream_socket_client("ssl://" . $orignal_parse . ":443", $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $get);
        $cert = stream_context_get_params($read);
        return openssl_x509_parse($cert['options']['ssl']['peer_certificate']);
    }
}
