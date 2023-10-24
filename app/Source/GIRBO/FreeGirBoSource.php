<?php

namespace App\Source\GIRBO;

use Illuminate\Support\Facades\Log;
use App\Utils\HttpClient\HttpClient;
use Illuminate\Support\Facades\Storage;
use App\Service\FinancialData\DTO\BalanceDTO;
use GuzzleHttp\Exception\BadResponseException;

class FreeGirBoSource
{
    private const NALOG_RU = 'https://bo.nalog.ru';

    /** @var string */
    private string $inn;
    public ?string $companyId = null;
    
    public function __construct(string $inn)
    {
        $this->inn = $inn;
        $this->search();
    }
    
    public function search()
    {
        try {
            $response = $this->request('/nbo/organizations/search?query=' . $this->inn . '&page=0', 'GET');
            $company = $response->content[0];
            $this->companyId = $company->id;
        } catch (\Throwable) {
        }
    }
    
    public function exists()
    {
        return $this->companyId !== null;
    }
    
    /**
     * Получить баланс организации
     *
     */
    public function getBalance()
    {
        try {
            $response = $this->request('/nbo/organizations/search?query=' . $this->inn . '&page=0', 'GET');
            $company = $response->content[0];
            
            $bfoList = $this->request('/nbo/organizations/' . $company->id . '/bfo/', 'GET');
            $lastId = $bfoList[0]->id;
            
            $response = $this->request('/nbo/bfo/' . $lastId . '/details', 'GET');
            $data = $response[0];
            $data->periodYear = $bfoList[0]->period;
            return $data;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Получить баланс организации
     *
     */
    public function getPdf()
    {
        try {
            $response = $this->request('/nbo/organizations/search?query=' . $this->inn . '&page=0', 'GET');
            $company = $response->content[0];
            
            $fileName = 'Отчет БФО за 2022 - ' . $this->inn . '.pdf';
            
            $path = Storage::path('/temp/' . $fileName);
            Storage::put($path, '');
            $guzzleClient = new HttpClient();
            $guzzleClient->request('GET', self::NALOG_RU . '/download/bfo/pdf/' . $company->id . '?period=2022', ['sink' => $path]);
            return $path;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Получить баланс организации
     *
     */
    public function getLastBalance(): ?BalanceDTO
    {
        try {

            $response = $this->request('/nbo/organizations/search?query=' . $this->inn . '&page=0', 'GET');
            $company = $response->content[0];

            $bfoList = $this->request('/nbo/organizations/' . $company->id . '/bfo/', 'GET');
            $lastId = $bfoList[0]->id;

            $response = $this->request('/nbo/bfo/' . $lastId . '/details', 'GET');
            $data = $response[0];
            $data->periodYear = $bfoList[0]->period;
        } catch (\Throwable $exception) {
            return null;
        }

        $balance = $data;
        $balanceDto = new BalanceDTO();

        $balanceDto->code_1110 = $balance->balance->current1110 ?? 0;
        $balanceDto->code_1120 = $balance->balance->current1120 ?? 0;
        $balanceDto->code_1130 = $balance->balance->current1130 ?? 0;
        $balanceDto->code_1140 = $balance->balance->current1140 ?? 0;
        $balanceDto->code_1150 = $balance->balance->current1150 ?? 0;
        $balanceDto->code_1160 = $balance->balance->current1160 ?? 0;
        $balanceDto->code_1170 = $balance->balance->current1170 ?? 0;
        $balanceDto->code_1180 = $balance->balance->current1180 ?? 0;
        $balanceDto->code_1100 = $balance->balance->current1100 ?? 0;
        $balanceDto->code_1210 = $balance->balance->current1210 ?? 0;
        $balanceDto->code_1220 = $balance->balance->current1220 ?? 0;
        $balanceDto->code_1230 = $balance->balance->current1230 ?? 0;
        $balanceDto->code_1240 = $balance->balance->current1240 ?? 0;
        $balanceDto->code_1250 = $balance->balance->current1250 ?? 0;
        $balanceDto->code_1260 = $balance->balance->current1260 ?? 0;
        $balanceDto->code_1200 = $balance->balance->current1200 ?? 0;
        $balanceDto->code_1600 = $balance->balance->current1600 ?? 0;
        $balanceDto->code_1310 = $balance->balance->current1310 ?? 0;
        $balanceDto->code_1320 = $balance->balance->current1320 ?? 0;
        $balanceDto->code_1340 = $balance->balance->current1340 ?? 0;
        $balanceDto->code_1350 = $balance->balance->current1350 ?? 0;
        $balanceDto->code_1360 = $balance->balance->current1360 ?? 0;
        $balanceDto->code_1370 = $balance->balance->current1370 ?? 0;
        $balanceDto->code_1300 = $balance->balance->current1300 ?? 0;
        $balanceDto->code_1410 = $balance->balance->current1410 ?? 0;
        $balanceDto->code_1420 = $balance->balance->current1420 ?? 0;
        $balanceDto->code_1430 = $balance->balance->current1430 ?? 0;
        $balanceDto->code_1450 = $balance->balance->current1450 ?? 0;
        $balanceDto->code_1400 = $balance->balance->current1400 ?? 0;
        $balanceDto->code_1510 = $balance->balance->current1510 ?? 0;
        $balanceDto->code_1520 = $balance->balance->current1520 ?? 0;
        $balanceDto->code_1530 = $balance->balance->current1530 ?? 0;
        $balanceDto->code_1540 = $balance->balance->current1540 ?? 0;
        $balanceDto->code_1550 = $balance->balance->current1550 ?? 0;
        $balanceDto->code_1500 = $balance->balance->current1500 ?? 0;
        $balanceDto->code_1700 = $balance->balance->current1700 ?? 0;

        $balanceDto->code_2110 = $balance->financialResult->current2110 ?? 0;
        $balanceDto->code_2120 = $balance->financialResult->current2120 ?? 0;
        $balanceDto->code_2100 = $balance->financialResult->current2100 ?? 0;
        $balanceDto->code_2210 = $balance->financialResult->current2210 ?? 0;
        $balanceDto->code_2220 = $balance->financialResult->current2220 ?? 0;
        $balanceDto->code_2200 = $balance->financialResult->current2200 ?? 0;
        $balanceDto->code_2310 = $balance->financialResult->current2310 ?? 0;
        $balanceDto->code_2320 = $balance->financialResult->current2320 ?? 0;
        $balanceDto->code_2330 = $balance->financialResult->current2330 ?? 0;
        $balanceDto->code_2340 = $balance->financialResult->current2340 ?? 0;
        $balanceDto->code_2350 = $balance->financialResult->current2350 ?? 0;
        $balanceDto->code_2300 = $balance->financialResult->current2300 ?? 0;
        $balanceDto->code_2410 = $balance->financialResult->current2410 ?? 0;
        $balanceDto->code_2430 = $balance->financialResult->current2430 ?? 0;
        $balanceDto->code_2450 = $balance->financialResult->current2450 ?? 0;
        $balanceDto->code_2460 = $balance->financialResult->current2460 ?? 0;
        $balanceDto->code_2400 = $balance->financialResult->current2400 ?? 0;

        return $balanceDto;
    }


    /**
     * @param string $url
     * @param string $method
     * @param array $data
     *
     * @return null|string
     */
    private function request(string $url, string $method, array $data = [])
    {
        $guzzleClient = new HttpClient(['verify' => false, 'timeout' => 30]);
        try {
            $response = $guzzleClient->request($method, self::NALOG_RU . $url, $data)->getBody()->getContents();
            return $response ? json_decode($response) : null;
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

}
