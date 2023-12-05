<?php

namespace Modules\Profiler\Service;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Modules\Profiler\Service\Processors\MemoryProcessor;
use Modules\Profiler\Service\Processors\GitInfoProcessor;

/**
 * Class Analyze
 *
 * @package Modules\Profiler
 */
class Analyze
{
    public $phpVersion = null;
    public $startTime = null;
    public $bootTime = null;
    public $executedTime = null;
    public $user = null;
    public $projectDir = null;
    public $url = null;
    
    public $request = null;
    public $route = null;
    public $clientIp = null;
    public $server = null;
    public $session = null;
    public $logs = [];
    
    public $breadcrumbs;
    
    /**
     * @var \Modules\Profiler\Analyze|null
     */
    private static $instance;
    
    public static function getInstance(): Analyze
    {
        if (static::$instance === null) {
            static::$instance = new static();
        }
        
        return static::$instance;
    }
    
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function setRequest($request){
        
        Analyze::getInstance()->user = Auth::user();
        Analyze::getInstance()->session = $request->hasSession() ? $request->session() : null;
        
        Analyze::getInstance()->request = new \stdClass();
        Analyze::getInstance()->request->path = $request->path();
        Analyze::getInstance()->request->fullPath = $request->url();
        Analyze::getInstance()->request->method = $request->getMethod();
        Analyze::getInstance()->request->cookie = $request->cookies;
        //Analyze::getInstance()->request->query_params = $request->query;
        Analyze::getInstance()->request->data = $request->all();
        Analyze::getInstance()->request->headers = $request->headers;
        Analyze::getInstance()->request->resolver = $request->getRouteResolver();
        Analyze::getInstance()->clientIp = $request->getClientIp();
        Analyze::getInstance()->server = $request->server->all();
    }

    /**
     * @param \Illuminate\Routing\Route $request
     * @return void
     */
    public function setRouteResolver($request){
        
        Analyze::getInstance()->route = new \stdClass();
        Analyze::getInstance()->route->uri = $request->uri ?? null;
        Analyze::getInstance()->route->methods = $request->methods ?? null;
        Analyze::getInstance()->route->middleware = $request->computedMiddleware ?? null;
        Analyze::getInstance()->route->action = $request->action['uses'] ?? null;
    }
    
    /**
     * Get all breadcrumbs
     *
     * @return array<mixed>
     */
    public function getAnalyze(): array
    {
        return [
            'php' => PHP_VERSION,
            'laravel' => App::version(),
            'git' => GitInfoProcessor::get(),
            'connectionStatus' => connection_status(),
            'sysGetloadavg' => sys_getloadavg(),
            'memoryPeakUsage' => MemoryProcessor::getMemoryPeakUsage(),
            'breadcrumbs' => Breadcrumbs::getBreadcrumbs(),
            'user' => $this->user,
            'session' => $this->session,
            'route' => $this->route,
            'url' => $this->url,
            'projectDir' => $this->projectDir,
            'request' => $this->request,
            'server' => $this->server,
            'startTime' => $this->startTime,
            'executedTime' => microtime(true) - $this->startTime,
            'logs' => $this->logs,
        ];
    }
}
