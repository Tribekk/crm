<?php

namespace Modules\Secure\Analyze;

use Illuminate\Support\Arr;
use Modules\Secure\Analyze\Dto\TestInfo;
use Modules\Secure\Analyze\Dto\RequestState;

/**
 * Class GenericRoute
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedRoute
{
    public bool $withHttp = false;
    public array $methodArguments = [];
    public array $requestArguments = [];
    public array $urlArguments = [];
    public array $anonymousArgs = [];
    
    /** @var array<RequestState> */
    public array $requests = [];
    
    public ?TestInfo $test;
    public $finalUri;
    public $sendData;
    
    public ScannedAction $action;
    
    public function __construct(
        public $domain,
        public $methods,
        public $uri,
        public $name,
        public $actionMethod,
        public $middlewares,
        public $vendor,
    ) {
    }
    
    public function isPutRequest(): bool
    {
        return in_array('PUT', $this->methods);
    }
    
    public function isDeleteRequest(): bool
    {
        return in_array('DELETE', $this->methods);
    }
    
    public function isPostRequest(): bool
    {
        return in_array('POST', $this->methods);
    }
    
    public function isPatchRequest(): bool
    {
        return in_array('PATCH', $this->methods);
    }
    
    public function isGetRequest(): bool
    {
        return in_array('GET', $this->methods);
    }
    
    public function getTypeRequest(): string
    {
        if ($this->isGetRequest()) {
            return 'GET';
        }
        if ($this->isPostRequest()) {
            return 'POST';
        }
        if ($this->isPatchRequest()) {
            return 'PATCH';
        }
        if ($this->isPutRequest()) {
            return 'PUT';
        }
        if ($this->isDeleteRequest()) {
            return 'DELETE';
        }
        return 'GET';
    }
    
    public function getActionMethod()
    {
        return Arr::last(explode('@', $this->actionMethod));
    }
    
    public function getActionController()
    {
        return Arr::first(explode('@', $this->actionMethod));
    }
    
}
