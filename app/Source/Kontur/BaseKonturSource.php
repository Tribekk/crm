<?php

declare(strict_types=1);

namespace App\Source\Kontur;

use App\Source\Kontur\DTO\CompanyAnalyticsDTO;
use App\Source\Kontur\DTO\CompanyDataDTO;
use App\Source\Kontur\DTO\CompanyEGRDetailsDTO;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use Throwable;
use function json_decode;

/**
 * Class BaseKonturSource
 *
 * @package App\Service\Kontur
 * @author  yzen.dev
 */
class BaseKonturSource
{
    /** Префикс к данным из Redis */
    private const REDIS_PREFIX = 'kontur_';

    /** Время хранения данных в Redis - 20 минут */
    private const REDIS_TIMEOUT = 20 * 60;

    /**
     * Обращение к методу companyAffiliates/req (Актуализация реквизитов)
     *
     * @link https://focus-api.kontur.ru/api3/req/userform
     *
     * @param string      $inn  ИНН Клиента
     * @param null|string $ogrn ОГРН Клиента
     *
     * @return CompanyDataDTO|null
     * @throws ClassNotFoundException
     * @static
     */
    public static function getReq(string $inn, string $ogrn = null): ?CompanyDataDTO
    {
        $result = self::makeRequest($inn, config('kontur.base.method_req'), false, $ogrn);
        if (!$result) {
            return null;
        }
        return (new Hydrator())->create(CompanyDataDTO::class, $result[0]);
    }

    /**
     * Выполнение запроса к Контуру
     *
     * @param null|string $inn       ИНН
     * @param string      $method    Наименование метода
     * @param boolean     $onlyFirst только первый полученный элемент
     * @param null|string $ogrn      ОГРН
     *
     * @return mixed
     */
    private static function makeRequest(?string $inn, string $method, bool $onlyFirst = true, string $ogrn = null): mixed
    {
        $redisKey = self::REDIS_PREFIX . $method . '_' . $inn;

        try {
            $uri = config('kontur.url') . config('kontur.version') . $method;
            $result = Http::withHeaders([
                'http_errors' => false,
                'verify' => false,
                'allow_redirects' => false,
            ])
                ->get(
                    $uri,
                    [
                        'key' => config('kontur.token'),
                        'inn' => $inn,
                        'ogrn' => $ogrn,
                    ]
                )->body();
        } catch (Throwable $exception) {
            return null;
        }

        $result = json_decode($result, false);
        if (empty($result)) {
            return null;
        }

        if ($onlyFirst) {
            $result = self::prepareResponse($inn, $result);
        }
        Redis::set($redisKey, json_encode($result));
        Redis::expire($redisKey, self::REDIS_TIMEOUT);
        return $result;
    }

    /**
     * Приведение ответа к нужному формату
     *
     * @param string $inn
     * @param mixed  $result
     *
     * @return mixed
     */
    private static function prepareResponse(string $inn, mixed $result): mixed
    {
        if (empty($result) || isset($result->error)) {
            return null;
        }

        $result = $result[0] ?? null;
        $type = strlen($inn) === 12 ? 'IP' : 'UL';
        $result->type = $type;
        if (property_exists($result, $type)) {
            $data = $result->$type;
            unset($result->$type);
            $result->data = $data;
        }
        return $result;
    }

    /**
     * @param string $inn ИНН Клиента
     *
     * @return CompanyEGRDetailsDTO|null
     *
     * Обращение к методу egrDetails (Расширенные сведения на основе ЕГРЮЛ/ЕГРИП)
     *
     * @throws ClassNotFoundException
     * @link       https://focus-api.kontur.ru/api3/egrDetails/userform
     */
    public static function getEGRDetails(string $inn): ?CompanyEGRDetailsDTO
    {
        $result = self::makeRequest($inn, config('kontur.base.method_egr_details'), false);
        if (!$result) {
            return null;
        }

        return (new Hydrator())->create(CompanyEGRDetailsDTO::class, $result[0]);
    }

    /**
     * @param string $inn
     * @param null|string $ogrn
     *
     * @return CompanyAnalyticsDTO
     * @throws ClassNotFoundException
     */
    public static function getAnalytics(string $inn, ?string $ogrn = null): CompanyAnalyticsDTO
    {
        $result = self::makeRequest($inn, config('kontur.base.method_analytics'), false);
        if (!$result) {
            return self::getEmptyAnalytics($inn, $ogrn);
        }
        return (new Hydrator())->create(CompanyAnalyticsDTO::class, $result[0]);
    }

    /**
     * Пустой результат аналитики
     *
     * @param string $inn
     * @param null|string $ogrn
     *
     * @return CompanyAnalyticsDTO
     * @throws ClassNotFoundException
     */
    private static function getEmptyAnalytics(string $inn, ?string $ogrn = null): CompanyAnalyticsDTO
    {
        return (new Hydrator())->create(
            CompanyAnalyticsDTO::class,
            [
                'inn' => $inn,
                'ogrn' => $ogrn ?? '',
            ]
        );
    }
}
