<?php

declare(strict_types=1);

namespace App\Source\Tagim;

use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Helpers\Helper;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Modules\Telegram\Logger\Template\IntegrationNotificationTemplate;

/**
 * Class TagimSource
 *
 * @package App\SourceFactory\Tagim
 * @author  yzen.dev
 */
class TagimSource
{
    /**
     * Префикс к данным из Redis
     */
    private const REDIS_PREFIX = 'tagim_';
    
    /**
     * Время хранения данных в Redis
     * 20 минут
     */
    private const REDIS_TIMEOUT = 20 * 60;
    
    /**
     * Выполнение GET запроса к api.tagim
     *
     * @param string $method Наименование метода
     * @param string $key
     *
     * @return mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private static function makeGetRequest(string $method, string $key): mixed
    {
        $uniqueHash = md5($method . $key);
        $redisKey = self::REDIS_PREFIX . $method . '_' . $uniqueHash;
        $redisResult = Cache::get($redisKey);
        $redisResult = json_decode((string)$redisResult, false);
        
        if (!empty($redisResult)) {
            return $redisResult;
        }
        
        $client = new Client();
        $uri = config('tagim.url') . $method;
        $body = ['http_errors' => false, 'allow_redirects' => true];
        try {
            $res = $client->request('GET', $uri, $body);
            $result = json_decode($res->getBody()->getContents(), false);
        } catch (\Exception $exception) {
            Log::alert('Ошибка вызова TagimService' . PHP_EOL . $exception);
            IntegrationNotificationTemplate::handle('Ошибка вызова TagimService: ' . $uri);
            $result = null;
        }
        
        if ($result) {
            Cache::put($redisKey, json_encode($result, JSON_UNESCAPED_UNICODE), self::REDIS_TIMEOUT);
        }
        
        return $result;
    }
    
    /**
     * Выполнение запроса к api.tagim
     *
     * @param string $method Наименование метода
     *
     * @param array  $data   Отправляемые данные
     *
     * @return mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private static function makePostRequest(string $method, array $data): mixed
    {
        $uniqueHash = md5(json_encode($data));
        $redisKey = self::REDIS_PREFIX . $method . '_' . $uniqueHash;
        $redisResult = Cache::get($redisKey);
        $redisResult = json_decode((string)$redisResult, false);
        
        if (!empty($redisResult)) {
            return $redisResult;
        }
        
        $client = new Client();
        $uri = config('tagim.url') . $method;
        $body = array_merge($data, ['http_errors' => false, 'allow_redirects' => true]);
        try {
            $res = $client->request('POST', $uri, $body);
            $result = json_decode($res->getBody()->getContents(), false);
        } catch (\Exception $exception) {
            Log::alert('Ошибка вызова TagimService' . PHP_EOL . $exception);
            $result = null;
        }
        
        if ($result) {
            Cache::put($redisKey, json_encode($result, JSON_UNESCAPED_UNICODE), self::REDIS_TIMEOUT);
        }
        
        return $result;
    }

    /**
     * Получение информации о закупке
     *
     * @param string $number
     * @param bool $assoc
     *
     * @return mixed
     * @throws GuzzleException
     */
    public static function getPurchaseData(string $number, bool $assoc = false): mixed
    {
        $tagimData = self::makePostRequest(
            config('tagim.method_purchase_find'),
            [
                'query' => [
                    'purchase' => $number,
                ],
            ]
        );

        // если закупка день в день
        if (isset($tagimData->error) || is_null($tagimData)) {
            $tagimData = self::makePostRequest(
                config('tagim.method_purchase_from_eis'),
                [
                    'query' => [
                        'purchase' => $number,
                    ],
                ]
            );
        }
        
        if (is_null($tagimData)) {
            $tagimData = new \stdClass();
            $tagimData->error = true;
        }
        
        return $assoc ? Helper::objectToArray($tagimData) : $tagimData;
    }
    
    /**
     * Поиск банка по БИК
     *
     * @param string|integer $bik БИК Банка
     *
     * @return mixed
     */
    public static function getBankInfoByBIK($bik)
    {
        return self::makeGetRequest(config('tagim.method_bik') . $bik, $bik);
    }
    
    /**
     * Поиск информации о клиенте
     *
     * @param string $inn
     * @param ?string $spz
     * @param bool $assoc
     *
     * @return mixed
     */
    public static function findCustomer(string $inn, ?string $spz = null, bool $assoc = false)
    {
        $params = ['inn' => $inn];
        if ($spz) $params = ['spz' => $spz];
        
        $tagimData = self::makePostRequest(
            config('tagim.method_find_organization'),
            [
                'query' => $params,
            ]
        );
        
        return $assoc ? Helper::objectToArray($tagimData) : $tagimData;
    }
    
    /**
     * Проверка пользователя по {name} в списке экстремистов
     *
     * @param null|string $name ФИО проверяющегося
     * @param string|null $date Дата рождения
     *
     * @return bool Принадлежность к экстремистам
     */
    public static function isTerrorist(?string $name, $date = null): bool
    {
        if (empty($name)) {
            return false;
        }
        $tagimData = self::makePostRequest(config('tagim.method_terror'), ['query' => ['name' => $name]]);
        
        if (!empty($tagimData->status ?? null) && !empty($date)) {
            $result = $tagimData->status === 200 && Carbon::parse($date)->equalTo(Carbon::parse($tagimData->data->birthday));
        } else {
            $result = !empty($tagimData->status) && $tagimData->status === 200;
        }
        
        return $result;
    }

    /**
     * @param string $inn
     * @param float|null $sum
     * @param Carbon|null $dateFrom
     * @param Carbon|null $dateTo
     * @return object|null
     *
     * @throws GuzzleException
     */
    public static function getContracts(string  $inn, ?float  $sum = null, ?Carbon $dateFrom = null, ?Carbon $dateTo = null): ?object
    {
        $query = ['inn' => $inn];
        if (!empty($sum)) {
            $query['summ'] = $sum;
        }
        if (!empty($dateFrom)) {
            $query['dateFrom'] = $dateFrom->format('d.m.Y');
        }
        if (!empty($dateTo)) {
            $query['dateTo'] = $dateTo->format('d.m.Y');
        }
        return self::makePostRequest(config('tagim.method_contracts'), ['query' => $query]);
    }

}
