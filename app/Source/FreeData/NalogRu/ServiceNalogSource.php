<?php

namespace App\Source\FreeData\NalogRu;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Throwable;

class ServiceNalogSource
{
    private const NALOG_RU = 'https://service.nalog.ru';

    /**
     * Получить баланс организации
     *
     */
    public function check(string $inn)
    {

        $guzzleClient = new Client(['verify' => false, 'timeout' => 30]);
        try {
            $headers = [
                'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
                'Host' => 'bankrot.fedresurs.ru',
                'Content-Type' => 'application/x-www-form-urlencoded; charset=UTF-8',
                'Accept' => 'application/json, text/javascript, */*; q=0.01',
                'Referer' => 'https://service.nalog.ru/disqualified.do',
                'Sec-Ch-Ua' => '"Not.A/Brand";v="8", "Chromium";v="114", "YaBrowser";v="23"',
                'Sec-Ch-Ua-Platform' => '"macOS"',
                'Cookie' => '_ym_uid=1667408114533685521; _ym_d=1687459534; JSESSIONID=712F11D87DA60F06515EAADC2CF23753; _ym_visorc=b; _ym_isad=2'
            ];
            $response = $guzzleClient->request('POST', self::NALOG_RU . '/disqualified-proc.json', [
                'headers' => $headers,
                'form_data' => [
                    'page' => null,
                    'pageSize' => null,
                    'm' => null,
                    'fam' => null,
                    'nam' => null,
                    'otch' => null,
                    'bd' => null,
                    'bp' => null,
                    'query' => $inn,
                ],
            ])->getBody()->getContents();
            if ($response === null) {
                return null;
            }
            $body = json_decode($response);
            return empty($body->data);
        } catch (Throwable $e) {
            Log::error($e);
        }

        return null;
    }

}
