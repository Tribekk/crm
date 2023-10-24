<?php

namespace Modules\Secure\Analyze\Scanners;

use Throwable;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use GuzzleHttp\TransferStats;
use Modules\Secure\Analyze\ScannedRoute;
use Modules\Secure\Analyze\Dto\UploadFile;
use Modules\Secure\Analyze\Dto\RequestState;
use Modules\Secure\Analyze\ScannedRouteCollection;
use Modules\Secure\Analyze\Scanners\HttpFaker\HttpFaker;
use Modules\Secure\Analyze\Scanners\HttpFaker\RequestFake;

/**
 * Class HttpScanner
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class HttpScanner
{
    /**
     * @var null|string|\Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    private ?string $host;
    /**
     * @var array
     */
    private array $tokens;
    /**
     * @var array|\Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    private array $users;
    
    /**
     * @var int
     */
    private int $index = 0;
    
    /**
     * @var \Modules\Secure\Analyze\Scanners\HttpFaker\HttpFaker
     */
    private HttpFaker $httpFaker;
    
    /**
     *
     */
    public function __construct()
    {
        $this->httpFaker = new HttpFaker();
        $this->host = config('scanner.host');
        $this->users = config('scanner.users') ?? [];
    }
    
    /**
     * @return void
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    protected function setUp(): void
    {
        if (empty($this->users)) {
            return;
        }
        
        $loginKey = config('scanner.credentials_keys.login') ?? 'login';
        $passwordKey = config('scanner.credentials_keys.password') ?? 'password';
        
        foreach ($this->users as $slug => $credentials) {
            if (isset($credentials['guest'])) {
                $this->tokens[$slug] = null;
                continue;
            }
            
            $client = new Client();
            $request = $client->request('POST', $this->host . 'api/v1/auth/login', [
                'exceptions' => false, 'http_errors' => false,
                'json' => [
                    $loginKey => $credentials['login'],
                    $passwordKey => $credentials['password'],
                ],
            ]);
            $response = json_decode($request->getBody()->getContents(), false, 512, JSON_THROW_ON_ERROR);
            
            $this->tokens[$slug] = $response->data->token;
        }
        
        dump('Credentials: ');
        dump($this->tokens);
    }
    
    /**
     * @param \Modules\Secure\Analyze\ScannedRouteCollection $routeCollection
     *
     * @return \Modules\Secure\Analyze\ScannedRouteCollection
     * @throws \GuzzleHttp\Excep]tion\GuzzleException|\JsonException
     */
    public function scan(ScannedRouteCollection $routeCollection): ScannedRouteCollection
    {
        dump('Find routes: ' . $routeCollection->count());
        $this->setUp();
        /** @var ScannedRoute $route */
        return $routeCollection
            ->map(fn($route) => $this->secure($route));
    }
    
    /**
     * asd
     *
     * @param ScannedRoute $route
     *
     * @return ScannedRoute|null
     * @throws \Exception
     */
    protected function secure(ScannedRoute $route): ?ScannedRoute
    {
        if (empty($this->tokens)) {
            return $route;
        }
        
        $request = $this->httpFaker->prepareFakeData($route);
        
        $route->withHttp = true;
        try {
            $this->sendRequests($route, $request);
            sleep(1);
        } catch (Throwable  $e){
            dump('-----------------------');
            dump($route->finalUri);
            dump($e->getMessage());
            dump('-----------------------');
        }
        
        return $route;
    }
    
    /**
     * @param \Modules\Secure\Analyze\ScannedRoute $route
     * @param \Modules\Secure\Analyze\Scanners\HttpFaker\RequestFake $request
     *
     * @return void
     * @throws \JsonException
     */
    private function sendRequests(ScannedRoute $route, RequestFake $request): void
    {
        $route->finalUri = $this->host . $request->uri;
        $route->sendData = json_encode($request->body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        dump(++$this->index . ') ' . $route->getTypeRequest() . ': ' . $route->uri . ' -> ' . $route->finalUri);
        
        $client = new Client(['base_uri' => $this->host]);
        
        $times = [];
        $promises = [];
        foreach ($this->tokens as $slug => $token) {
            $header = [
                'exceptions' => false,
                'http_errors' => false,
                $request->type => $request->body,
                'on_stats' => function (TransferStats $stats) use (&$times, $slug) {
                    $times[$slug] = $stats->getTransferTime();
                },
            ];
            
            if ($token) {
                $header['headers'] = ['Authorization' => 'Bearer ' . $token];
            }
            
            $promises[$slug] = $client->requestAsync(
                $route->getTypeRequest(),
                $route->finalUri,
                $header
            );
        }
        
        $responses = Utils::settle($promises)->wait();
        
        foreach ($this->tokens as $slug => $token) {
            dump($slug . ' - code ' . $responses[$slug]['value']->getStatusCode());
            $route->requests[$slug] = new RequestState(
                $times[$slug],
                $responses[$slug]['state'] === 'fulfilled' ? $responses[$slug]['value']->getStatusCode() : 0,
                $responses[$slug]['state'] === 'fulfilled' ? $responses[$slug]['value']->getBody()->getContents() : 'empty'
            );
        }
        
        // validate status response by role
        foreach ($route->requests as $slug => $response) {
            if (empty($route->action->roles)) {
                continue;
            }
            $validStatus = ($response->status >= 200 && $response->status <= 300) || $response->status !== 401;
            if ($validStatus && !in_array($this->users[$slug]['type'], $route->action->roles)) {
                $response->secure = false;
            }
        }
    }
}
