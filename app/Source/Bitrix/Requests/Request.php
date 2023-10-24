<?php

namespace App\Source\Bitrix\Requests;

use Throwable;
use RuntimeException;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use App\Service\Logging\LogService;
use App\Source\Bitrix\Configs\IConfig;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Exception\RequestException;
use App\Source\Bitrix\Helpers\ResponseHelper;

class Request
{
    
    /**
     * Перед каждым запросом добавлять delay в 500ms
     *
     * @var bool
     */
    public bool $shouldDelayBeforeRequest = false;
    
    /** @var int Задержка перед запросом в 500 милисекунд. Используется при  $this->shouldDelayBeforeRequest === true */
    public int $delayTime = 500_000;
    
    /**
     * @param \GuzzleHttp\Client                $client
     * @param \App\Source\Bitrix\Configs\Config $config
     */
    public function __construct(
        protected Client  $client,
        protected IConfig $config,
    ) {
    }
    
    /**
     * @return \App\Source\Bitrix\Configs\IConfig
     */
    public function getConfig(): IConfig
    {
        return $this->config;
    }
    
    /**
     * @param bool $shouldDelay
     *
     * @return $this
     */
    public function withDelay(bool $shouldDelay = true): self
    {
        $this->shouldDelayBeforeRequest = $shouldDelay;
        return $this;
    }
    
    /**
     * @param string $endpoint
     * @param array  $params
     * @param array  $options
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function post(string $endpoint, array $params, array $options = []): array
    {
        return $this->execute($endpoint, $params, 'POST', $options);
    }
    
    /**
     * @param string $endpoint
     * @param array  $params
     * @param array  $options
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function get(string $endpoint, array $params, array $options = []): array
    {
        return $this->execute($endpoint, $params, 'GET', $options);
    }
    
    /**
     * @param string $endpoint
     * @param array  $params  - Данные для тела запроса
     * @param string $method
     * @param array  $options - Параметры http запроса
     *
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Throwable
     */
    public function execute(string $endpoint, array $params, string $method = 'POST', array $options = []): array
    {
        $url = $this->prepareUrl($endpoint);
        $resultOptions = $this->prepareOptions($params, $options);
        
        (new LogService())->logBigObject(sprintf('Делаем запрос в битрикс: %s', $endpoint), ['url' => $url, 'resultOptions' => $resultOptions]);
        
        try {
            if ($this->shouldDelayBeforeRequest) {
                usleep($this->delayTime);
            }
            $response = $this->client->request($method, $url, $resultOptions);
            $content = json_decode($response->getBody()->getContents(), true);
        } catch (Throwable $e) {
            if ($e instanceof RequestException) {
                throw new RuntimeException(
                    sprintf('Ошибка при запросе в битрикс. Получили код: %d', $e->getResponse()->getStatusCode()) . PHP_EOL .
                    $e->getResponse()->getBody()->getContents(),
                );
            }
            throw $e;
        }
        
        if (isset($content['error'])) {
            throw new RuntimeException(
                sprintf('Произошла ошибка при запросе в битрикс: %s', ResponseHelper::errorToHuman($content['error']))
            );
        }
        
        if ($response->getStatusCode() !== 200) {
            throw new RuntimeException(
                sprintf('Ошибка при запросе в битрикс. Получили код: %d', $response->getStatusCode())
            );
        }
        
        Log::debug(
            sprintf('Получили ответ из битрикса: %s', $endpoint), ['request' => $resultOptions, 'response' => $content]
        );
        
        return $content;
    }
    
    /**
     * @param string $endpoint
     *
     * @return string
     */
    protected function prepareUrl(string $endpoint): string
    {
        # Обезопасим себя от trailing slash
        $webhookUrl = preg_replace('/\/$/', '', $this->config->getWebhookUrl());
        return $webhookUrl . '/' . $endpoint . '.json';
    }
    
    /**
     * @param array $params  - Данные для тела запроса
     * @param array $options - Параметры http запроса
     *
     * @return array
     */
    protected function prepareOptions(array $params, array $options): array
    {
        $params = array_merge(
            [
                'http_errors' => true,
                'verify' => false,
                'headers' => [
                    'User-Agent' => 'Bitrix24 CRest PHP ' . $this->config->getVersion(),
                ],
            ],
            $params,
        );
        
        return array_merge($params, $options);
    }
    
}
