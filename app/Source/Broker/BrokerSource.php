<?php

declare(strict_types=1);

namespace App\Source\Broker;

use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Class BrokerSource
 *
 * @package App\Source\Broker
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BrokerSource
{
    /** Временная директория для файлов выгрузки */
    private const TEMP_DIRECTORY = 'temp/broker';
    /** Префикс к данным из Redis */
    private const REDIS_PREFIX = 'broker_';
    /** Время хранения данных в Redis - 10 минут */
    private const REDIS_TIMEOUT = 10 * 60;
    private string $url;
    private string $token;
    private Client $client;

    /**
     */
    public function __construct()
    {
        $this->url = config('broker.api.url');
        $this->token = config('broker.api.token');
        $this->client = new Client();
    }

    /**
     * Получить демо-доступ
     *
     * @param string $email
     * @param string $name
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getDemo(string $email, string $name): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-26/Poluchenie-dostupa
        return $this->sendPostRequests('agent/demo', [
            'email' => $email,
            'name' => $name,
        ], true);
    }

    /**
     * Отправить POST-запрос
     *
     * @param string     $point    Поинт запроса
     * @param array|null $query    Данные запроса
     * @param bool       $keyless  Необходимо ли использовать ключ аутентификации
     * @param bool       $forcibly Принудительный запрос - без использования кеша
     *
     * @return mixed|null
     * @throws Exception
     */
    protected function sendPostRequests(
        string $point,
        ?array $query = null,
        bool   $keyless = false,
        bool   $forcibly = false
    ): mixed
    {
        if (!$keyless && empty($this->token)) {
            throw new Exception('Не задан ключ интеграции с сервисом');
        }

        if (!$forcibly && !is_null($cache = $this->getCache($point, $query))) {
            return $cache;
        }

        $data = ['headers' => [], 'json' => $query];
        if (!$keyless) {
            $data['headers']['Authorization'] = 'Bearer ' . $this->token;
        }

        try {
            $response = $this->client->post("{$this->url}/{$point}", $data);
            if ($response->getStatusCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            $content = $response->getBody()->getContents();

            $this->setCache($content, $point, $query);

            return empty($content) ? null : json_decode($content);
        } catch (RequestException $exception) {
            if ($exception->getCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
                'content' => $exception->getResponse()->getBody()->getContents(),
                'code' => $exception->getCode(),
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        } catch (Throwable $exception) {
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        }
    }

    /**
     * @param string     $point
     * @param array|null $query
     *
     * @return mixed|null
     */
    private function getCache(string $point, ?array $query = null): mixed
    {
        $redisResult = Cache::get($this->getKey($point, $query));
        if (!empty($redisResult)) {
            return json_decode($redisResult);
        }
        return null;
    }

    /**
     * Ключ редис
     *
     * @param string     $point
     * @param array|null $query
     *
     * @return string
     */
    private function getKey(string $point, ?array $query = null): string
    {
        return self::REDIS_PREFIX
            . sha1("{$this->url}/{$point}" . ($query ? json_encode($query) : ''));
    }

    /**
     * @param mixed      $content
     * @param string     $point
     * @param array|null $query
     *
     * @return void
     */
    private function setCache(mixed $content, string $point, ?array $query = null): void
    {
        Cache::set($this->getKey($point, $query), $content, self::REDIS_TIMEOUT);
    }

    /**
     * Список организаций
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanies(?array $query = null): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-21/Spisok-organizacij
        return $this->sendPostRequests('company', $query);
    }

    /**
     * Список организаций с ВЭД
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getFEACompanies(?array $query = null): mixed
    {
        // https://tracker.yorobot.ru/articles/BR-A-37/Spisok-organizacij-s-VED
        return $this->sendPostRequests('company/fea', $query);
    }

    /**
     * Данные по организации
     *
     * @param string      $inn
     * @param string|null $ogrn
     *
     * @return mixed|null
     * @throws Exception
     */
    public function findCompany(string $inn, ?string $ogrn = null): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-3/Poluchenie-dannyh-organizacii-po-INN-i-OGRN
        return $this->sendGetRequests("company/find/{$inn}" . (!empty($ogrn) ? "/{$ogrn}" : ""));
    }

    /**
     * Отправить GET-запрос
     *
     * @param string     $point    Поинт запроса
     * @param array|null $query    Данные запроса
     * @param bool       $keyless  Необходимо ли использовать ключ аутентификации
     * @param bool       $forcibly Принудительный запрос - без использования кеша
     *
     * @return mixed|null
     * @throws Exception
     */
    protected function sendGetRequests(
        string $point,
        ?array $query = null,
        bool   $keyless = false,
        bool   $forcibly = false
    ): mixed
    {
        if (empty($this->token)) {
            throw new Exception('Не задан ключ интеграции с сервисом');
        }

        if (!$forcibly && !is_null($cache = $this->getCache($point, $query))) {
            return $cache;
        }

        $data = ['headers' => [], 'query' => $query];
        if (!$keyless) {
            $data['headers']['Authorization'] = 'Bearer ' . $this->token;
        }

        try {
            $response = $this->client->get("{$this->url}/{$point}", $data);
            if ($response->getStatusCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            $content = $response->getBody()->getContents();
            $this->setCache($content, $point, $query);
            return empty($content) ? null : json_decode($content);
        } catch (RequestException $exception) {
            if ($exception->getCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
                'content' => $exception->getResponse()->getBody()->getContents(),
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        } catch (Throwable $exception) {
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        }
    }

    /**
     * Данные по организации
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompany(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-4/Poluchenie-dannyh-organizacii-po-ID
        return $this->sendGetRequests("company/{$id}");
    }

    /**
     * Финансовые данные
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyBalance(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-14/Finansovye-dannye-organizacii
        return $this->sendGetRequests("company/{$id}/balance");
    }

    /**
     * Документ баланса
     *
     * @param string $id
     * @param int    $year
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyBalanceDocument(string $id, int $year): mixed
    {
        return $this->getContentRequest("company/{$id}/balance/document/{$year}");
    }

    /**
     * Отправить GET-запрос
     *
     * @param string     $point
     * @param array|null $query
     * @param bool       $keyless
     * @param bool       $forcibly
     *
     * @return mixed|null
     * @throws Exception
     */
    protected function getContentRequest(
        string $point,
        ?array $query = null,
        bool   $keyless = false,
        bool   $forcibly = false
    ): mixed
    {
        if (empty($this->token)) {
            throw new Exception('Не задан ключ интеграции с сервисом');
        }

        if (!$forcibly && !is_null($cache = $this->getCache($point, $query))) {
            return $cache;
        }

        $data = ['headers' => [], 'query' => $query];
        if (!$keyless) {
            $data['headers']['Authorization'] = 'Bearer ' . $this->token;
        }

        try {
            $response = $this->client->get("{$this->url}/{$point}", $data);
            if ($response->getStatusCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            $content = $response->getBody()->getContents();
            $this->setCache($content, $point, $query);
            return $content;
        } catch (RequestException $exception) {
            if ($exception->getCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
                'content' => $exception->getResponse()->getBody()->getContents(),
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        } catch (Throwable $exception) {
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        }
    }

    /**
     * Налоги
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyTax(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-10/Nalogi
        return $this->sendGetRequests("company/{$id}/tax");
    }

    /**
     * Сведения о суммах недоимки и задолженности по пеням и штрафам
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyTaxArrears(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-31/Svedeniya-o-summah-nedoimki-i-zadolzhennosti-po-penyam-i-shtrafam
        return $this->sendGetRequests("company/{$id}/tax-arrears");
    }

    /**
     * Представители компании
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyFounders(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-6/Predstaviteli-kompanii
        return $this->sendGetRequests("company/{$id}/founders");
    }

    /**
     * Лицензии
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyLicenses(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-15/Licenzii-organizacii
        return $this->sendGetRequests("company/{$id}/licenses");
    }

    /**
     * Контакты
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyContacts(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-5/Kontakty-kompanii
        return $this->sendGetRequests("company/{$id}/contacts");
    }

    /**
     * Данные о работниках
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyEmployees(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-8/Dannye-o-rabotnikah
        return $this->sendGetRequests("company/{$id}/employees");
    }

    /**
     * ЕИО
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyDirectors(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-7/Dannye-ob-ispolnitelnom-organe
        return $this->sendGetRequests("company/{$id}/directors");
    }

    /**
     * БГ
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyBankRegistry(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-13/Bankovskie-garantii
        return $this->sendGetRequests("company/{$id}/bank-registry");
    }

    /**
     * Сведения из реестра субъектов малого и среднего предпринимательства - получателей поддержки
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyMspSupports(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-9/Svedeniya-iz-reestra-subuektov-malogo-i-srednego-predprinimatelstva-poluchatelej-podderzhki
        return $this->sendGetRequests("company/{$id}/msp-supports");
    }

    /**
     * Реестр недобросовестных поставщиков
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyRnp(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-11/Reestr-nedobrosovestnyh-postavshikov
        return $this->sendGetRequests("company/{$id}/rnp");
    }

    /**
     * ЧС ЦБ
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyCbrBlackList(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-12/Chernyj-spisok-CB
        return $this->sendGetRequests("company/{$id}/cbr-black-list");
    }

    /**
     * Проверки
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanySanction(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-16/Proverki
        return $this->sendGetRequests("company/{$id}/sanction");
    }

    /**
     * Контракты
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyContracts(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-25/Opyt-kontrakty
        return $this->sendGetRequests("company/{$id}/contracts");
    }

    /**
     * Арбитражные дела
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyLegalCases(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-25/Opyt-kontrakty
        return $this->sendGetRequests("company/{$id}/legal-cases");
    }

    /**
     * Приостановки по счетам
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getAccountSuspensions(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BR-A-33/Priostanovki-po-schetam
        return $this->sendGetRequests("company/{$id}/account-suspensions");
    }

    /**
     * Сообщение С Федресурса
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyFederalMessages(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BR-A-34/Soobshenie-s-Fedresursa
        return $this->sendGetRequests("company/{$id}/federal-messages");
    }

    /**
     * Сообщение С Федресурса
     *
     * @param string $id
     * @param string $messageId
     * @param string $documentId
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyFederalMessageDocument(string $id, string $messageId, string $documentId): mixed
    {
        return $this->getContentRequest("company/{$id}/federal-messages/{$messageId}/document/{$documentId}/download");
    }

    /**
     * Исторические данные компании
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanyEvents(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BR-A-36/Istoricheskie-dannye-kompanii
        return $this->sendGetRequests("company/{$id}/events");
    }

    /**
     * Сейлеры
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getCompanySeller(string $id): mixed
    {
        return $this->sendGetRequests("company/{$id}/seller");
    }

    /**
     * Список организаций
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getWinners(?array $query = null): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-23/Spisok-pobeditelej
        return $this->sendPostRequests('winner', $query);
    }

    /**
     * Список организаций
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getWarranties(?array $query = null): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-23/Spisok-pobeditelej
        return $this->sendPostRequests('warranty', $query);
    }

    /**
     * Список сейлеров
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getSellers(?array $query = null): mixed
    {
        return $this->sendPostRequests('sellers', $query);
    }

    /**
     * Данные по победителю
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getWinner(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-24/Poluchenie-dannyh-o-pobede-po-ID
        return $this->sendGetRequests("winner/{$id}");
    }

    /**
     * Данные по победителю
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getWarranty(string $id): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-24/Poluchenie-dannyh-o-pobede-po-ID
        return $this->sendGetRequests("warranty/{$id}");
    }

    /**
     * Данные по победителю
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getWinnersToExcel(?array $query = null): mixed
    {
        return $this->saveContentRequest("winner/export/excel", $query);
    }

    /**
     * Отправить POST-запрос
     *
     * @param string     $point
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    protected function saveContentRequest(string $point, ?array $query = null): mixed
    {
        if (empty($this->token)) {
            throw new Exception('Не задан ключ интеграции с сервисом');
        }

        if (!is_null($cache = $this->getCache($point, $query))) {
            $path = self::TEMP_DIRECTORY . '/' . Carbon::now()->format('Y-m-d-H-i-s') . '.xlsx';
            Storage::put($path, $cache);
            return $path;
        }

        $data = [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
            ],
            'json' => $query
        ];

        try {
            $response = $this->client->post("{$this->url}/{$point}", $data);
            if ($response->getStatusCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            $content = $response->getBody()->getContents();

            $this->setCache($content, $point, $query);

            $path = self::TEMP_DIRECTORY . '/' . Carbon::now()->format('Y-m-d-H-i-s') . '.xlsx';
            Storage::put($path, $content);

            return $path;
        } catch (RequestException $exception) {
            if ($exception->getCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
                'content' => $exception->getResponse()->getBody()->getContents(),
                'code' => $exception->getCode(),
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        } catch (Throwable $exception) {
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        }
    }

    /**
     * Данные по победителю
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function getWarrantiesToExcel(?array $query = null): mixed
    {
        return $this->saveContentRequest("warranty/export/excel", $query);
    }

    /**
     * Создать запись в реестре БГ и кредитов
     *
     * @param array|null $query
     *
     * @return mixed|null
     * @throws Exception
     */
    public function createBankRegistry(?array $query = null): mixed
    {
        // https://tracker.yorobot.ru/articles/BROKER-A-30/Dobavit-novuyu-zapis-v-reestr
        if (!app()->environment('production')) {
            $query['source_amount'] = 'test';
        } else {
            $query['source_amount'] = 'yofin';
        }
        $result = $this->sendPostRequests('bank-registry', $query, true, true);
        if (empty($result->data ?? null) || empty($result->data->entity_id ?? null)) {
            return $result;
        }
        $this->sendGetRequests("company/{$result->data->entity_id}/bank-registry", null, true, true);
        return $result;
    }

    /**
     * Удалить запись из реестра БГ и кредитов
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function deleteBankRegistry(string $id): mixed
    {
        return $this->sendDeleteRequests("bank-registry/{$id}");
    }

    /**
     * Отправить DELETE-запрос
     *
     * @param string $point Поинт запроса
     *
     * @return mixed|null
     * @throws Exception
     */
    protected function sendDeleteRequests(string $point): mixed
    {
        if (empty($this->token)) {
            throw new Exception('Не задан ключ интеграции с сервисом');
        }

        $data = ['headers' => ['Authorization' => 'Bearer ' . $this->token]];

        try {
            $response = $this->client->delete("{$this->url}/{$point}", $data);
            if ($response->getStatusCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            $content = $response->getBody()->getContents();
            return empty($content) ? null : json_decode($content);
        } catch (RequestException $exception) {
            if ($exception->getCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'exception' => $exception,
                'content' => $exception->getResponse()->getBody()->getContents(),
                'code' => $exception->getCode(),
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        } catch (Throwable $exception) {
            Log::error("Запрос в BROKER произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'exception' => $exception,
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        }
    }

    /**
     * Скоринг контрагента
     *
     * @param string $id
     *
     * @return mixed|null
     * @throws Exception
     */
    public function scoring(string $id): mixed
    {
        return $this->sendGetRequests("scoring/{$id}");
    }

    /**
     * Скоринг контрагента по ИНН и ОГРН
     *
     * @param string      $inn
     * @param string|null $ogrn
     *
     * @return mixed|null
     * @throws Exception
     */
    public function scoringFind(string $inn, ?string $ogrn = null): mixed
    {
        return empty($ogrn) ? $this->sendGetRequests("scoring/find/{$inn}")
            : $this->sendGetRequests("scoring/find/{$inn}/{$ogrn}");
    }
}
