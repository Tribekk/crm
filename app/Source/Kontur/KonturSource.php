<?php

declare(strict_types=1);

namespace App\Source\Kontur;

use App\Utils\HttpClient\HttpClient;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use ClassTransformer\ClassTransformer;
use App\Source\Kontur\DTO\CompanyDataDTO;
use App\Source\Kontur\DTO\CompanyAnalyticsDTO;
use App\Source\Kontur\DTO\CompanyEGRDetailsDTO;

/**
 * Class KonturService
 *
 * @package App\Service\Kontur
 * @author  yzen.dev
 */
class KonturSource
{
    /** Префикс к данным из Redis */
    private const REDIS_PREFIX = 'kontur_';

    /** Время хранения данных в Redis - 20 минут */
    private const REDIS_TIMEOUT = 20 * 60;

    /** методы возвращающие файл */
    private const FILE = [
        '/excerpt',
    ];

    /**
     * Выполнение запроса к Контуру
     *
     * @param string $method Наименование метода
     * @param array  $queryData
     *
     * @return mixed
     */
    private static function request(string $method, $queryData = [])
    {
        $query = array_merge(['key' => config('kontur.token')], $queryData);
        try {
            $guzzleClient = new Client();
            $uri = config('kontur.url') . config('kontur.version') . $method;
            $result = $guzzleClient->request(
                'GET',
                $uri,
                [
                    'query' => $query,
                    'http_errors' => false,
                    'verify' => false,
                    'allow_redirects' => false,
                ]
            )->getBody()->getContents();
        } catch (\Throwable $exception) {
            Log::error($exception);
            return null;
        }

        $result = \json_decode($result, false);
        if (empty($result)) {
            return null;
        }
        return $result;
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
    private static function makeRequest(?string $inn, string $method, bool $onlyFirst = true, string $ogrn = null)
    {
        $redisKey = self::REDIS_PREFIX . $method . '_' . $inn;
        /*$redisResult = Redis::get($redisKey);
        if (!empty($redisResult)) {
            return json_decode($redisResult, false);
        }*/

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

        } catch (\Throwable $exception) {
            Log::error(
                sprintf('Ошибка запроса в контур, метод %s, ИНН %s. %s', $method, $inn, $exception->getMessage()) . PHP_EOL . $exception,
                ['uri' => config('kontur.url') . config('kontur.version') . $method, 'inn' => $inn, 'method' => $method, 'onlyFirst' => $onlyFirst, 'ogrn' => $ogrn]
            );
            return null;
        }
        if (\in_array($method, self::FILE)) {
            return $result;
        }

        $result = \json_decode($result, false);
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
     * Обращение к списку методов Контура
     *
     * @param string $inn     ИНН Клиента
     * @param array  $methods Список методов, к которым необходимо обратиться
     *
     * @return \App\Source\Kontur\KonturData
     * @static
     */
    public static function get(string $inn, array $methods)
    {
        $konturData = new KonturData();
        foreach ($methods as $method) {
            $m = 'get' . $method;
            if (method_exists(self::class, $m)) {
                $res = self::$m($inn);
                $konturData->$method = $res !== false ? $res->$method : false;
            }
        }
        return $konturData;
    }

    /**
     * Обращение к методу companyAffiliates/req (Актуализация реквизитов)
     *
     * @link https://focus-api.kontur.ru/api3/req/userform
     *
     * @param string      $inn  ИНН Клиента
     * @param null|string $ogrn ОГРН Клиента
     *
     * @return CompanyDataDTO|null
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     * @static
     */
    public static function getReq(string $inn, string $ogrn = null): ?CompanyDataDTO
    {
        $result = self::makeRequest($inn, config('kontur.affiliates.method_req'), false, $ogrn);
        if (!$result) {
            return null;
        }
        $data = collect($result)->filter(function ($item) use ($inn) {
            return ($item->inn ?? '') === $inn;
        });
        if (!$data) {
            return null;
        }
        if ($data->count() > 1) {
            $companyDataDTOs = $data->map(function ($item) {
                return ClassTransformer::transform(CompanyDataDTO::class, $item);
            });
            $activeCompanyDataDTOs = $companyDataDTOs->filter(function (CompanyDataDTO $item) {
                return $item->status->isActive();
            });
            if ($activeCompanyDataDTOs->count() === 1) {
                return $activeCompanyDataDTOs->first();
            }
            if ($activeCompanyDataDTOs->count() === 0) {
                return $companyDataDTOs->filter(function (CompanyDataDTO $item) {
                    return !empty($item->registrationDate);
                })->sortByDesc('registrationDate')->first();
            }
            return $activeCompanyDataDTOs->filter(function (CompanyDataDTO $item) {
                return !empty($item->registrationDate);
            })->sortByDesc('registrationDate')->first();
        }
        return ClassTransformer::transform(CompanyDataDTO::class, $data->first());
    }

    /**
     * @param string $inn ИНН Клиента
     *
     * @return \App\Source\Kontur\KonturData
     *
     * Обращение к методу egrDetails (Расширенные сведения на основе ЕГРЮЛ/ЕГРИП)
     *
     * @link       https://focus-api.kontur.ru/api3/egrDetails/userform
     *
     */
    public static function getEGRDetails(string $inn): ?CompanyEGRDetailsDTO
    {
        $result = self::makeRequest($inn, config('kontur.affiliates.method_egr_details'), false);
        if (!$result) {
            return null;
        }
        $data = collect($result)->filter(function ($item) use ($inn) {
            return ($item->inn ?? '') === $inn;
        });
        if (!$data) {
            return null;
        }
        if ($data->count() > 1) {
            return $data->map(function ($item) {
                return ClassTransformer::transform(CompanyEGRDetailsDTO::class, $item);
            })->filter(function (CompanyEGRDetailsDTO $item) {
                return !empty($item->nalogRegBody->nalogRegDate ?? null);
            })->sortByDesc(function (CompanyEGRDetailsDTO $item) {
                return $item->nalogRegBody->nalogRegDate;
            })->first();
        }
        return !$data ? null : ClassTransformer::transform(CompanyEGRDetailsDTO::class, $data->first());
    }

    /**
     * Актуализация реквизитов с данными из ЕГР
     *
     * @param null|string $inn
     * @param string|null $ogrn
     *
     * @return ?CompanyDataDTO
     */
    public static function getReqEGRDetails(?string $inn, string $ogrn = null): ?CompanyDataDTO
    {
        $companyData = self::getReq($inn, $ogrn);
        if (!$companyData) {
            return null;
        }
        $companyEGRDetails = self::getEGRDetails($inn);
        if (!$companyEGRDetails) {
            return $companyData;
        }

        $companyData->okved = $companyEGRDetails->principalActivity->code;
        $companyData->address = $companyData->isIP() ? $companyEGRDetails->address : $companyData->address;
        $companyData->kAddress = $companyData->isIP() ? $companyEGRDetails->kAddress : $companyData->kAddress;
        $companyData->regionCode = $companyEGRDetails->regionCode ?? $companyData->regionCode;
        $companyData->nalogRegistrationDate = $companyEGRDetails->nalogRegBody->nalogRegDate;

        // Доля директора
        $individualShareholder = $companyEGRDetails->getShareholderByINN($companyData->individual->inn ?? '');
        if ($individualShareholder) {
            $companyData->individual->share = $individualShareholder->share;
        }

        return $companyData;
    }

    /**
     * @param string      $inn
     * @param null|string $ogrn
     *
     * @return \App\Source\Kontur\DTO\CompanyAnalyticsDTO
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public static function getAnalytics(string $inn, ?string $ogrn = null): CompanyAnalyticsDTO
    {
        $result = self::makeRequest($inn, config('kontur.affiliates.method_analytics'), false);
        if (!$result) {
            return self::getEmptyAnalytics($inn, $ogrn);
        }
        $data = collect($result)->filter(function ($item) use ($inn) {
            return ($item->inn ?? '') === $inn;
        });
        if (!$data) {
            return self::getEmptyAnalytics($inn, $ogrn);
        }
        if ($data->count() > 1) {
            if (empty($ogrn)) {
                $companyData = self::getReq($inn);
                $ogrn = $companyData->ogrn;
            }

            return ClassTransformer::transform(
                CompanyAnalyticsDTO::class,
                $data->first(function ($item) use ($ogrn) {
                    return ($item->ogrn ?? '') === $ogrn;
                })
            );
        }
        return !$data ? self::getEmptyAnalytics($inn, $ogrn)
            : ClassTransformer::transform(CompanyAnalyticsDTO::class, $data->first());
    }

    /**
     * Пустой результат аналитики
     *
     * @param string      $inn
     * @param null|string $ogrn
     *
     * @return CompanyAnalyticsDTO
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    private static function getEmptyAnalytics(string $inn, ?string $ogrn = null): CompanyAnalyticsDTO
    {
        return ClassTransformer::transform(
            CompanyAnalyticsDTO::class,
            (object)([
                'inn' => $inn,
                'ogrn' => $ogrn ?? '',
            ])
        );
    }

    /**
     * Обращение к методу licences (Информация о лицензиях)
     *
     * @link https://focus-api.kontur.ru/api3/analytics/userform
     *
     * @param string $inn ИНН Клиента
     *
     * @return \App\Source\Kontur\KonturData
     * @static
     */
    public static function getLicences(string $inn): KonturData
    {
        $konturData = new KonturData();

        $konturData->licences = self::makeRequest($inn, config('kontur.method_licenses'))->licenses;
        return $konturData;
    }

    /**
     * Обращение к методу buh (Показатели бухгалтерской отчетности)
     *
     * @link https://focus-api.kontur.ru/api3/buh/userform
     *
     * @param string $inn ИНН Клиента
     *
     * @return \App\Source\Kontur\KonturData
     * @static
     */
    public static function getBuh(string $inn): KonturData
    {
        $konturData = new KonturData();
        $konturData->buh = self::makeRequest($inn, config('kontur.method_buh'));
        return $konturData;
    }

    /**
     * Обращение к методу contacts (Контакты из Контур.Справочника)
     *
     * @link https://focus-api.kontur.ru/api3/contacts/userform
     *
     * @param string $inn ИНН Клиента
     *
     * @return \App\Source\Kontur\KonturData
     * @static
     */
    public static function getContacts(string $inn): KonturData
    {
        $konturData = new KonturData();
        $konturData->contacts = self::makeRequest($inn, config('kontur.method_contacts'));
        return $konturData;
    }

    /**
     * Обращение к методу govPurchasesOfParticipant (Госзакупки участника)
     *
     * @link https://focus-api.kontur.ru/api3/govPurchasesOfParticipant/userform
     *
     * @param string $inn ИНН Клиента
     *
     * @return KonturData
     * @static
     */
    public static function getExperience(string $inn): KonturData
    {
        $konturData = new KonturData();
        $konturData->experience = self::makeRequest($inn, config('kontur.method_gov_purchases_of_participant'));
        return $konturData;
    }

    /**
     * @param string $inn
     *
     * @return KonturData
     */
    public static function getSites(string $inn): KonturData
    {
        $konturData = new KonturData();
        $konturData->sites = self::makeRequest($inn, config('kontur.method_sites'));
        return $konturData;
    }

    /**
     * Обращение к методу excerpt (Выписка из ЕГРЮЛ/ЕГРИП)
     *
     * @link https://focus-api.kontur.ru/api3/excerpt/userform
     *
     * @param string $inn ИНН Клиента
     *
     * @return KonturData
     * @static
     */
    public static function getExcerpt(string $inn): KonturData
    {
        $konturData = new KonturData();
        $konturData->excerpt = self::makeRequest($inn, config('kontur.method_excerpt'));
        return $konturData;
    }

    /**
     * Обращение к методу stat (Статистика использования методов API)
     *
     * @link https://focus-api.kontur.ru/api3/stat
     *
     * @return KonturData
     * @static
     */
    public static function getStat(): KonturData
    {
        $konturData = new KonturData();
        $konturData->stat = self::request(config('kontur.method_stat'));
        return $konturData;
    }

    /**
     * Обращение к методу fnsBlockedBankAccounts (Решения налоговых органов о приостановлении операций по счетам)
     *
     * @link https://focus-api.kontur.ru/api3/fnsBlockedBankAccounts/userform
     *
     * @param string $inn ИНН Клиента
     *
     * @return \App\Source\Kontur\KonturData
     * @static
     */
    public static function getFnsBlockedBankAccounts(string $inn): KonturData
    {
        $konturData = new KonturData();
        $konturData->fnsBlockedBankAccounts = self::makeRequest($inn, config('kontur.method_fns_blocked'));
        return $konturData;
    }

}
