<?php

declare(strict_types=1);

namespace App\Source\Robot;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Class RobotSource
 *
 * @package App\Source\Robot
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RobotSource
{
    /**
     * Поиск банка по БИК
     *
     * @param string $bik БИК Банка
     *
     * @return mixed
     * @throws GuzzleException
     */
    public static function getBankInfoByBIK(string $bik): mixed
    {
        return self::makeGetRequest('https://eis.yorobot.ru/api/bik/' . $bik);
    }

    /**
     * Выполнение GET запроса к api.tagim
     *
     * @param string $uri
     *
     * @return mixed
     * @throws GuzzleException
     */
    private static function makeGetRequest(string $uri): mixed
    {
        $redisResult = Cache::get("robot:{$uri}");
        $redisResult = json_decode((string)$redisResult, false);
        if (!empty($redisResult)) {
            return $redisResult;
        }
        $client = new Client(['verify' => false]);
        $body = ['http_errors' => false, 'allow_redirects' => true];
        try {
            $response = $client->request('GET', $uri, $body);
            $result = json_decode($response->getBody()->getContents(), false);
            if ($result) {
                Cache::put("robot:{$uri}", json_encode($result, JSON_UNESCAPED_UNICODE));
            }
            return $result;
        } catch (Exception $exception) {
            Log::alert('Ошибка обращения к сервису Robot ' . PHP_EOL . $exception);
            return null;
        }
    }
}
