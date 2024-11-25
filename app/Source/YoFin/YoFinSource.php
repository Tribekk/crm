<?php

declare(strict_types=1);

namespace App\Source\YoFin;

use App\Models\Setting;
use App\Source\YoFin\Dto\CreateBidDto;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Class YoFinSource
 *
 * @package App\Source\YoFin
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class YoFinSource
{
    private string $url;
    private string $token;

    private Client $client;

    /**
     */
    public function __construct()
    {
        $this->url = Setting::getSetting('YOFIN_API_URL');
        $this->token = Setting::getSetting('YOFIN_API_TOKEN');
        $this->client = new Client();
    }

    /**
     * Получить демо-доступ
     *
     * @param CreateBidDto $dto
     *
     * @return mixed|null
     * @throws Exception
     */
    public function createBid(CreateBidDto $dto): mixed
    {
        return $this->sendPostRequests('bid/create', $dto->toArray());
    }

    /**
     * Отправить POST-запрос
     *
     * @param string     $point Поинт запроса
     * @param array|null $query Данные запроса
     *
     * @return mixed|null
     * @throws Exception
     */
    protected function sendPostRequests(string $point, ?array $query = null): mixed
    {
        if (empty($this->token)) {
            throw new Exception('Не задан ключ интеграции с сервисом');
        }

        $data = [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token
            ],
            'json' => array_merge($query, ['source' => url('/')])
        ];

        try {
            $response = $this->client->post( "{$this->url}/{$point}", $data);
            $content = $response->getBody()->getContents();
            return empty($content) ? null : json_decode($content);
        } catch (RequestException $exception) {
            if ($exception->getCode() === 401) {
                throw new Exception('Недействительный ключ интеграции с сервисом');
            }
            Log::error("Запрос на YOFIN произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
                'content' => $exception->getResponse()->getBody()->getContents(),
                'code' => $exception->getCode(),
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        } catch (\Throwable $exception) {
            Log::error("Запрос на YOFIN произошел с ошибкой: " . $exception->getMessage(), [
                'url' => "{$this->url}/{$point}",
                'query' => $query,
                'exception' => $exception,
            ]);
            throw new Exception('Не удалось получить ответ от сервиса');
        }
    }
}
