<?php

namespace App\Source\GIRBO;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Utils\HttpClient\HttpClient;
use Illuminate\Support\Facades\Storage;
use App\Service\FinancialData\DTO\BalanceDTO;
use GuzzleHttp\Exception\BadResponseException;

class GIRBOSource
{
    private const NALOG_RU = 'https://bo.nalog.ru';
    
    /** @var string URL сервиса */
    private string $url;
    
    /** @var string Логин для доступа к сервису */
    private string $login;
    
    /** @var string Пароль для доступа к сервису */
    private string $password;
    
    /** @var int Таймаут */
    private int $timeout;
    
    /** @var string  */
    private string $accessToken = '';
    
    /** @var string  */
    private string $tokenType = '';
    
    /** @var string */
    private string $inn;
    
    /**
     * Инициализазация
     *
     * @param string $inn
     *
     * @return \App\Source\GIRBO\GIRBOSource
     */
    public function init(string $inn): GIRBOSource
    {
        $this->url = config('nalog-ru.url');
        $this->login = config('nalog-ru.login');
        $this->password = config('nalog-ru.password');
        $this->timeout = config('nalog-ru.timeout');
        
        if (empty($this->url) || empty($this->login) || empty($this->password)) {
            Log::warning('NALOG.RU: Необходимо настроить доступ к сервису в .env (GIR_BO_URL, GIR_BO_LOGIN, GIR_BO_PASSWORD)');
        }
        $this->inn = $inn;
        if (!$this->auth()) {
            Log::warning('NALOG.RU: Неудачная аутентификация');
        }
        return $this;
    }
    
    /**
     * Получить баланс организации за указанный период
     *
     * @param string $period
     *
     * @return null|\App\Service\FinancialData\DTO\BalanceDTO
     */
    public function search(): ?BalanceDTO
    {
        $files = $this->files($period);
        if (!$files || !isset($files->content) || empty($files->content)) {
            Log::warning('NALOG.RU: Не удалось получить список файлов');
            return null;
        }
        $file = $files->content[0];
        if (!isset($file->token)) {
            Log::warning('NALOG.RU: Не удалось получить ключ файла');
            return null;
        }
        $fileContent = $this->getFile($file->token);
        if (!$fileContent) {
            Log::warning('NALOG.RU: Не удалось получить файл по ключу');
            return null;
        }
        return PrepareDTO::prepareBalance($fileContent);
    }
    
    /**
     * Получить баланс организации за указанный период
     *
     * @param string $period
     *
     * @return null|\App\Service\FinancialData\DTO\BalanceDTO
     */
    public function getBalance(string $period): ?BalanceDTO
    {
        $files = $this->files($period);
        if (!$files || !isset($files->content) || empty($files->content)) {
            Log::warning('NALOG.RU: Не удалось получить список файлов');
            return null;
        }
        $file = $files->content[0];
        if (!isset($file->token)) {
            Log::warning('NALOG.RU: Не удалось получить ключ файла');
            return null;
        }
        $fileContent = $this->getFile($file->token);
        if (!$fileContent) {
            Log::warning('NALOG.RU: Не удалось получить файл по ключу');
            return null;
        }
        return PrepareDTO::prepareBalance($fileContent);
    }
    
    /**
     * Получить баланс организации за последний период
     *
     * @return null|\App\Service\FinancialData\DTO\BalanceDTO
     */
    public function getLastBalance(): ?BalanceDTO
    {
        $years = $this->getYears();
        if (empty($years)) {
            return null;
        }
        $period = max($years);
        return $this->getBalance($period);
    }
    
    /**
     * Сохранить за последний период в формате PDF
     *
     * @param int    $year
     * @param string $path
     *
     * @return bool
     */
    public function saveLastBalanceToPDF(int $year, string $path): bool
    {
        return $this->download($year, $path);
    }
    
    /**
     * Аутентификация
     *
     * @return bool
     */
    private function auth(): bool
    {
        $response = $this->request('/oauth/token', 'POST', [
            'headers' => [
                'Authorization' => 'Basic YXBpOjEyMzQ1Njc4OTA=',
            ],
            'form_params' => [
                'username' => $this->login,
                'password' => $this->password,
                'grant_type' => 'password',
            ],
        ]);
        
        if (!$response) {
            Log::warning("Неудачная аутентификация на NALOG.RU\n{$this->login}:{$this->password}", [$response]);
            return false;
        }
        $response = json_decode($response);
        $this->accessToken = $response->access_token;
        $this->tokenType = $response->token_type;
        
        return true;
    }
    
    /**
     * Список файлов за период
     *
     * @param int    $period
     * @param string $reportType
     *
     * @return null|mixed
     */
    private function files(int $period, string $reportType = 'BFO_TKS')
    {
        $response = $this->request(
            "/api/v1/files/?period={$period}&inn={$this->inn}&reportType={$reportType}&fileType=BFO&sort=uploadDate,desc",
            'GET',
            [
                'headers' => [
                    'Authorization' => "{$this->tokenType} {$this->accessToken}",
                ],
            ]
        );
        return $response ? json_decode($response) : null;
    }
    
    /**
     * Получить содержимое файла по его ключу
     *
     * @param string $fileToken
     *
     * @return null|false|\SimpleXMLElement
     */
    private function getFile(string $fileToken)
    {
        $response = $this->request("/api/v1/files/{$fileToken}", 'GET', [
            'headers' => [
                'Authorization' => "{$this->tokenType} {$this->accessToken}",
                'Content-Type' => 'text/xml; charset=windows-1251',
            ],
        ]);
        return $response ? simplexml_load_string($response) : null;
    }
    
    /**
     * Получить список доступных периодов
     *
     * @return null|mixed
     */
    private function getYears()
    {
        $response = $this->request('/api/v1/years', 'GET', [
            'headers' => [
                'Authorization' => "{$this->tokenType} {$this->accessToken}",
            ],
        ]);
        return $response ? json_decode($response) : null;
    }
    
    /**
     * Получить список типов отчетности
     *
     * @return null|mixed
     */
    private function getReportTypes()
    {
        $response = $this->request('/api/v1/dict/reportTypes', 'GET', [
            'headers' => [
                'Authorization' => "{$this->tokenType} {$this->accessToken}",
            ],
        ]);
        return $response ? json_decode($response) : null;
    }
    
    /**
     * Получить список типов файлов
     *
     * @return null|mixed
     */
    private function getFileTypes()
    {
        $response = $this->request('/api/v1/dict/fileTypes', 'GET', [
            'headers' => [
                'Authorization' => "{$this->tokenType} {$this->accessToken}",
            ],
        ]);
        return $response ? json_decode($response) : null;
    }
    
    /**
     * @param string $url
     * @param string $method
     * @param array  $data
     *
     * @return null|string
     */
    private function request(string $url, string $method, array $data = []): ?string
    {
        if (empty($this->url)) {
            return null;
        }
        $guzzleClient = Http::withHeaders(['verify' => false, 'timeout' => $this->timeout]);
        try {
            return $guzzleClient->send($method, "{$this->url}{$url}", $data)->body();
        } catch (BadResponseException $e) {
            Log::warning('NALOG.RU вернул ошибку сервера', [
                'url' => $this->url . $url,
                'method' => $method,
                'data' => $data,
                'message' => $e->getMessage(),
                'error' => $e,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Не получен ответ от NALOG.RU', [
                'url' => $this->url . $url,
                'method' => $method,
                'data' => $data,
                'message' => $e->getMessage(),
                'error' => $e,
            ]);
        }
        return null;
    }
    
    /**
     * Скачать отчетность за период в формате PDF
     *
     * @param int    $period
     * @param string $path
     *
     * @return bool
     */
    private function download(int $period, string $path): bool
    {
        $guzzleClient = new HttpClient(['verify' => false]);
        $url = self::NALOG_RU;
        
        try {
            // На сайте ищем ИД организации по ИНН
            $searchContent = $guzzleClient->request('GET', "{$url}/nbo/organizations/search?query={$this->inn}")->getBody()->getContents();
            if (empty($searchContent)) {
                return false;
            }
            $searchContent = json_decode($searchContent);
            if (!isset($searchContent->content) || empty($searchContent->content) || !isset($searchContent->content[0]->id)) {
                Log::warning("NALOG.RU: Не удалось получить ИД организации: {$this->inn} (период: $period)");
                return false;
            }
            $organizationId = $searchContent->content[0]->id;
            // Получаем ПДФ по ИД организации
            $content = file_get_contents("{$url}/download/bfo/pdf/{$organizationId}?period={$period}");
            if (!empty($content)) {
                Storage::disk('local')->put($path, $content);
            } else {
                Log::warning("NALOG.RU: Не удалось скачать баланс: {$url}/download/bfo/pdf/{$organizationId}?period={$period}");
            }
        } catch (\Throwable $e) {
            Log::warning("NALOG.RU: Не удалось скачать баланс в формате .PDF\n{$e->getMessage()}");
        }
        return true;
    }
}
