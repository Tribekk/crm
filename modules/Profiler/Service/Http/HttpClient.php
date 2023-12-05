<?php

namespace Modules\Profiler\Service\Http;

use GuzzleHttp\Client;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Exception\GuzzleException;
use App\Utils\HttpClient\HttpRequestExecuted;
use function event;

/**
 * Class Http
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class HttpClient extends Client
{
    /**
     * @param string $method
     * @param string $uri
     * @param array $options
     *
     * @return \Psr\Http\Message\ResponseInterface
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function request(string $method, $uri = '', array $options = []): ResponseInterface
    {
        $startTime = microtime(true);
    
        if (config('proxy.enabled') && empty($options['proxy'])) {
            $options['proxy'] = sprintf('%s:%s', config('proxy.host'), config('proxy.port'));
        }
        
        $data = parent::request($method, $uri, $options);
        $requestTime = microtime(true) - $startTime;
        event(new HttpRequestExecuted($uri, $method, $options, $startTime, $requestTime));
        return $data;
    }
    
    /**
     * Send an HTTP request.
     *
     * @param array $options Request options to apply to the given
     *                       request and to the transfer. See \GuzzleHttp\RequestOptions.
     *
     * @throws GuzzleException
     */
    public function send(RequestInterface $request, array $options = []): ResponseInterface
    {
        $startTime = microtime(true);
    
        if (config('proxy.enabled') && empty($options['proxy'])) {
            $options['proxy'] = sprintf('%s:%s', config('proxy.host'), config('proxy.port'));
        }
        
        $data = parent::send($request, $options);
        $requestTime = microtime(true) - $startTime;
        event(new HttpRequestExecuted($request->getUri(), $request->getMethod(), $options, $startTime, $requestTime));
        return $data;
    }
}
