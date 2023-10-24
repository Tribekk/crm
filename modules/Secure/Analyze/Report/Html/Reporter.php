<?php

namespace Modules\Secure\Analyze\Report\Html;

use Illuminate\Support\Str;
use Modules\Secure\Analyze\ScannedRoute;
use Modules\Secure\Analyze\Report\AbstractReport;
use Modules\Secure\Analyze\ScannedRouteCollection;
use Modules\Secure\Analyze\Scanners\ProjectRouteScanner;

/**
 * Class Reporter
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class Reporter extends AbstractReport
{
    
    /**
     * @param ScannedRouteCollection $routeCollection
     *
     * @return void
     * @throws \Exception
     */
    public function generate(ScannedRouteCollection $routeCollection)
    {
        $this->makeResources();
        $this->generateAllRoutes($routeCollection);
    }
    
    /**
     * @return void
     */
    public function makeResources(): void
    {
        if (!file_exists($this->basePath . '/public/secure/css')) {
            mkdir($this->basePath . '/public/secure/css', 0755);
        }
        if (!file_exists($this->basePath . '/public/secure/js')) {
            mkdir($this->basePath . '/public/secure/js', 0755);
        }
        
        copy(__DIR__ . '/template/css/main.css', $this->basePath . '/public/secure/css/main.css');
        copy(__DIR__ . '/template/css/bootstrap.min.css', $this->basePath . '/public/secure/css/bootstrap.min.css');
        copy(__DIR__ . '/template/js/code-formated.js', $this->basePath . '/public/secure/js/code-formated.js');
    }
    
    /**
     * @param ProjectRouteScanner $routeCollection
     *
     * @return void
     * @throws \Exception
     */
    public function generateAllRoutes(ScannedRouteCollection $routeCollection)
    {
        $content = '<html><title>Route secure report</title>';
        $content .= '<link href="css/bootstrap.min.css" rel="stylesheet">';
        $content .= '<link rel="stylesheet" href="css/main.css">';
        $content .= '<link rel="stylesheet" href="css/dark.min.css">';
        
        $content .= '<script src="js/highlight.min.js"></script>';
        $content .= '<body>';
        $content .= '<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
  <symbol id="home" viewBox="0 0 16 16" fill="currentColor">
    <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z"></path>
  </symbol>
</svg>';
        
        $content .= $this->getNavbar();
        $content .= '<div class="container-fluid"><div class="row">';
        $content .= '<main class="col-12 ms-sm-auto px-md-4 mt-4">';
        $content .= '<h3>Всего роутов: ' . $routeCollection->count() . ' </h3>';
        $content .= '<h5>Покрыто тестами: ' . $routeCollection->getTestedRoutes()->count() . ' </h5>';
        $content .= '<h5>Доступно гостям: ' . $routeCollection->getGuestRoutes()->count() . ' </h5>';
        
        /** @var \Modules\Secure\Analyze\ScannedRoute $route */
        foreach ($routeCollection as $route) {
            $content .= $this->getRouteCard($route);
        }
        
        $content .= '</div></main></div></div>';
        $content .= '<script src="js/code-formated.js" ></script>';
        $content .= '</body></html>';
        
        $this->saveFile('routes.html', $content);
    }
    
    /**
     * @return string
     */
    public function getRouteCard(ScannedRoute $route): string
    {
        $content = '';
        $hash = Str::uuid();
        $middleware = collect($route->middlewares)->implode("<br>");
        
        $method = collect($route->methods)
            ->filter(fn($method) => $method !== 'HEAD')
            ->map(
                function ($method) {
                    $style = '';
                    if ($method === 'GET') {
                        $style = 'background:#61affe';
                    }
                    if ($method === 'POST') {
                        $style = 'background:#49cc90';
                    }
                    if ($method === 'PATCH') {
                        $style = 'background:#50e3c2';
                    }
                    if ($method === 'PUT') {
                        $style = 'background:#fca130';
                    }
                    if ($method === 'DELETE') {
                        $style = 'background:#f93e3e';
                    }
                    
                    return '<span class="btn btn-primary btn-sm h-100" style="' . $style . '">' . $method . '</span>';
                },
            )->implode(' ');
        
        $border = '';
        $anonymousArgs = '';
        if (count($route->anonymousArgs) > 0) {
            $border = 'border-danger';
            $anonymousArgs = '<span data-tooltip="Имеется использование анонимных аргументов!" class="custom-tooltip btn btn-primary btn-sm btn-danger fs-4" style="line-height: inherit;color: yellow;">⚠️</span>';
        }
        
        $content .= '<div class="card mt-4 ' . $border . '">';
        $content .= '<div class="card-header d-flex justify-content-between">';
        $content .= '<div>';
        $content .= $anonymousArgs . ' URL: <a href="' . $route->finalUri . '">' . $route->uri . '</a>';
        $content .= '<span class="card-title font-monospace font-weight-bold ms-3 ps-3 border-start border-secondary">' . $route->actionMethod . '</span>';
        $content .= '</div>';
        $content .= $method;
        $content .= '</div>';
        
        $content .= '<div class="card-body">';
        
        
        $content .= '<div class="alert alert-info" role="alert">';
        $content .= '<div class="font-monospace">';
        $content .= $route->action->description ?? 'Описание отсутствует';
        $content .= '</div>';
        $content .= '</div>';
        
        if (!empty($route->action->roles)) {
            $content .= '<label class="card-text">Доступен для:</label>';
            $content .= '<div>';
            foreach ($route->action->roles as $role) {
                $content .= '<span class="btn btn-warning btn-sm h-100" style="background:#61affe">' . $role->getTitle() . '</span>';
            }
            $content .= '</div>';
        }
        
        if (!empty($route->action->permissions)) {
            $content .= '<label class="card-text">Права доступа(для банковских сотрудников):</label>';
            $content .= '<div>';
            foreach ($route->action->permissions as $permission) {
                $content .= '<span class="btn btn-warning btn-sm h-100" style="background:#61affe">' . $permission->getTitle() . '</span>';
            }
            $content .= '</div>';
        }
        
        $content .= '<table class="table table-striped">';
        $content .= '<thead>';
        $content .= '<tr>';
        $content .= '<th class="col-status-width" scope="col">Data</th>';
        $content .= '<th class="col-status-width" scope="col">Guest</th>';
        foreach ($route->requests as $slug => $request) {
            $content .= '<th class="col-status-width" scope="col">' . $slug . '</th>';
        }
        $content .= '</tr>';
        $content .= '</thead>';
        
        $content .= '<tbody>';
        $content .= '<tr>';
        $content .= '<th scope="row">Valid</th>';
        $content .= '<td>' . $this->getStatusBadge($route->validGuestRequest->status ?? null) . '</td>';
        
        foreach ($route->requests as $slug => $request) {
            $content .= '<th scope="col">' . $this->getStatusBadge($request->status ?? null) . '</th>';
        }
        $content .= '</tr>';
        
        $content .= '</tbody>';
        
        $content .= '</table>';
        
        $content .= '<button class="btn btn-primary btn-sm" type="button" data-button-toggle="collapse" data-collapse-target="collapse' . $hash . '" aria-expanded="false">Open</button>';
        
        $content .= '</div>';
        
        $content .= '<div  id="collapse' . $hash . '" class="card-footer bg-transparent collapse  ' . $border . '">';
        
        if ($route->withHttp) {
            $content .= '<div class="alert alert-primary" role="alert">';
            $content .= '<h6>URL:' . $route->finalUri . '</h6>';
            $content .= '<div>Send data:' .
                '<pre id="fixCode" style="padding: 20px 0; background: white">' .
                '<code class="language-json">' .
                json_encode(json_decode($route->sendData), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) .
                '</code>' .
                '</pre></div>';
            $content .= '</div>';
        }
        
        $content .= '<div class="card-title font-monospace font-weight-bold">';
        $content .= '<h5>Middlewares</h5>';
        $content .= $middleware;
        $content .= '</div>';
        
        if (isset($route->action->throws)) {
            $throws = collect($route->action->throws)->implode("<br>");
            $content .= '<div class="card-title font-monospace font-weight-bold">';
            $content .= '<h5>Throws</h5>';
            $content .= $throws;
            $content .= '</div>';
        }
        
        
        $content .= '<h5>Responses</h5>';
        
        $hashNoAuth = Str::uuid();
        $hashBadPractice = Str::uuid();
        $testedHash = Str::uuid();
        $argumentsHash = Str::uuid();
        $hashList = [];
        $content .= '<nav>';
        $content .= '<div class="nav nav-tabs" id="nav-tab" role="tablist">';
        
        $activeTab = 'active';
        if (count($route->action->badPractice) > 0) {
            $content .= '<button class="nav-link ' . $activeTab . '" data-button-tab="tab" data-tab-target="tabpanel' . $hashBadPractice . '" data-route-tab="' . $hash . '">' .
                '<span class="fs-4 me-2" style="line-height: inherit;color: red;">⚠️</span>' .
                'Bad Practice</button>';
            $activeTab = '';
        }
        if (isset($route->validGuestRequest)) {
            $content .= '<button class="nav-link ' . $activeTab . '" data-button-tab="tab" data-tab-target="tabpanel' . $hashNoAuth . '" data-route-tab="' . $hash . '">No Auth</button>';
            $activeTab = '';
        }
        
        foreach ($route->requests as $slug => $user) {
            $uuid = Str::uuid();
            $content .= '<button class="nav-link ' . $activeTab . '" data-button-tab="tab" data-tab-target="tabpanel' . $uuid . '" data-route-tab="' . $hash . '">' .
                $this->getStatusBadge($user->status) . ' ' . $slug . '</button>';
            $activeTab = '';
            $hashList[] = $uuid;
        }
        $content .= '<button class="nav-link ' . $activeTab . '" data-button-tab="tab" data-tab-target="tabpanel' . $argumentsHash . '" data-route-tab="' . $hash . '">Arguments</button>';
        $activeTab = '';
        if (isset($route->test)) {
            $content .= '<button class="nav-link ' . $activeTab . '" data-button-tab="tab" data-tab-target="tabpanel' . $testedHash . '" data-route-tab="' . $hash . '">Tested Route</button>';
            $activeTab = '';
        }
        $content .= '</div>';
        $content .= '</nav>';
        
        $content .= '<div class="tab-content" id="nav-tabContent">';
        $activeTabContent = 'active';
        if (count($route->action->badPractice) > 0) {
            $content .= '<div id="tabpanel' . $hashBadPractice . '" class="tab-pane fade show ' . $activeTabContent . '" data-route-tab-content="' . $hash . '">';
            $activeTabContent = '';
            $content .= '<div class="alert alert-danger" role="alert">';
            $content .= '<h3>Имеется использование анонимных аргументов!</h3>';
            $content .= '<ul>';
            foreach ($route->action->badPractice as $item) {
                $content .= '<li>' . $item . '</li>';
            }
            $content .= '</ul>';
            $content .= '<hr/>';
            $content .= '<pre id="codeAction" style="padding: 20px 0; background: white">' .
                '<code class="language-php">' .
                '<div id="routeBadPractice" style="display: none">' . json_encode($route->action->badPractice) . '</div>' .
                '    ' . $route->action->phpDoc . PHP_EOL .
                $route->action->code .
                '</code>' .
                '</pre>';
            $content .= '</div>';
            $content .= '</div>';
        }
        
        if (isset($route->requestArguments) || isset($route->anonymousArgs) || isset($route->methodArguments)) {
            $content .= '<div id="tabpanel' . $argumentsHash . '" class="tab-pane fade show ' . $activeTabContent . '" data-route-tab-content="' . $hash . '">';
            
            if (count($route->anonymousArgs) > 0) {
                $content .= '<h5>Anonymous Args:</h5>';
                
                $content .= '<table class="table table-striped">';
                $content .= '<thead>';
                $content .= '<tr>';
                $content .= '<th class="col-status-width" scope="col">Field</th>';
                $content .= '<th class="col-status-width" scope="col">Type</th>';
                $content .= '<th class="col-status-width" scope="col">Rules</th>';
                $content .= '<th class="col-status-width" scope="col">Ex class</th>';
                $content .= '</tr>';
                $content .= '</thead>';
                
                $content .= '<tbody>';
                
                /** @var \Modules\Secure\Analyze\ScannedArg $anonymousArg */
                foreach ($route->anonymousArgs as $anonymousArg) {
                    $content .= $this->renderArg($anonymousArg);
                }
                
                $content .= '</tbody>';
                $content .= '</table>';
            }
            
            if (count($route->requestArguments) > 0) {
                $content .= '<h5>Request Args:</h5>';
                
                $content .= '<table class="table table-striped">';
                $content .= '<thead>';
                $content .= '<tr>';
                $content .= '<th class="col-status-width" scope="col">Field</th>';
                $content .= '<th class="col-status-width" scope="col">Type</th>';
                $content .= '<th class="col-status-width" scope="col">Rules</th>';
                $content .= '<th class="col-status-width" scope="col">Ex class</th>';
                $content .= '</tr>';
                $content .= '</thead>';
                
                $content .= '<tbody>';
                
                foreach ($route->requestArguments as $arg) {
                    $content .= $this->renderArg($arg);
                }
                
                $content .= '</tbody>';
                $content .= '</table>';
            }
    
            if (count($route->methodArguments) > 0) {
                $content .= '<h5>Method Args:</h5>';
        
                $content .= '<table class="table table-striped">';
                $content .= '<thead>';
                $content .= '<tr>';
                $content .= '<th class="col-status-width" scope="col">Field</th>';
                $content .= '<th class="col-status-width" scope="col">Type</th>';
                $content .= '<th class="col-status-width" scope="col">Rules</th>';
                $content .= '<th class="col-status-width" scope="col">Ex class</th>';
                $content .= '</tr>';
                $content .= '</thead>';
        
                $content .= '<tbody>';
        
                foreach ($route->methodArguments as $arg) {
                    $content .= $this->renderArg($arg);
                }
        
                $content .= '</tbody>';
                $content .= '</table>';
            }
            $activeTabContent = '';
            $content .= '</div>';
        }
        
        if (isset($route->validGuestRequest)) {
            $content .= '<div id="tabpanel' . $hashNoAuth . '" class="tab-pane fade show ' . $activeTabContent . '" data-route-tab-content="' . $hash . '">';
            $activeTabContent = '';
            $content .= '<pre id="fixCode" style="padding: 20px 0; background: white">' .
                '<h6>' . $route->validGuestRequest->time . '</h6>' .
                '<code class="language-json">' .
                json_encode(json_decode($route->validGuestRequest->response), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) .
                '</code>' .
                '</pre>';
            $content .= '</div>';
        }
        
        $index = 0;
        foreach ($route->requests as $key => $user) {
            $content .= '<div id="tabpanel' . $hashList[$index++] . '" class="tab-pane fade show" data-route-tab-content="' . $hash . '">';
            $content .= '<pre id="fixCode" style="padding: 20px 0; background: white">' .
                '<h6>' . $user->time . '</h6>' .
                '<code class="language-json">' .
                json_encode(json_decode($user->response), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) .
                '</code>' .
                '</pre>';
            $content .= '</div>';
        }
        
        if (isset($route->test)) {
            $content .= '<div id="tabpanel' . $testedHash . '" class="tab-pane fade show" data-route-tab-content="' . $hash . '">';
            $content .= '<pre id="fixCode" style="padding: 20px 0; background: white">' .
                '<h5> Find tests: ' . $route->test->count . '</h5>' .
                '<code class="language-json">' .
                json_encode($route->test->files, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) .
                '</code>' .
                '</pre>';
            $content .= '</div>';
        }
        
        $content .= '</div>';
        
        
        $content .= '</div>';
        
        $content .= '</div>';
        
        return $content;
    }
    
    private function renderArg($arg, $childrenCount = 0)
    {
        
        $space = str_repeat('&nbsp', $childrenCount);
        $space .= str_repeat('|-', $childrenCount);
        $content = '';
        /** @var \Modules\Secure\Analyze\ScannedArg $anonymousArg */
        if ($arg instanceof \Modules\Secure\Analyze\ScannedArg) {
            try {
                $content .= '<tr>';
                $content .= '<td>' . $space . $arg->name . '</td>';
                $content .= '<td>' . implode(', ', $arg->types) . '</td>';
                $content .= '<td>' . implode(', ', $arg->rules) . '</td>';
                $content .= '<td>' . ($arg->class ?? '-') . '</td>';
                $content .= '</tr>';
            } catch (\Throwable) {
                dd($arg->rules);
            }
        }
        /** @var \Modules\Secure\Analyze\ScannedArgObject $anonymousArg */
        if ($arg instanceof \Modules\Secure\Analyze\ScannedArgObject) {
            $content .= '<tr>';
            $content .= '<td>' . $space . $arg->name . '</td>';
            $content .= '<td>object</td>';
            $content .= '<td>' . implode(', ', $arg->rules) . '</td>';
            $content .= '<td>' . ($arg->class ?? '-') . '</td>';
            $content .= '</tr>';
            $childrenCount++;
            foreach ($arg->fields as $field) {
                $content .= $this->renderArg($field, $childrenCount);
            }
        }
        /** @var \Modules\Secure\Analyze\ScannedArgArray $anonymousArg */
        if ($arg instanceof \Modules\Secure\Analyze\ScannedArgArray) {
            $content .= '<tr>';
            $content .= '<td>' . $space . $arg->name . '</td>';
            $content .= '<td>array</td>';
            $content .= '<td>' . implode(', ', $arg->rules) . '</td>';
            $content .= '<td>' . ($arg->class ?? '-') . '</td>';
            $content .= '</tr>';
            $childrenCount++;
            foreach ($arg->items as $field) {
                $content .= $this->renderArg($field, $childrenCount);
            }
        }
        return $content;
    }
    
    private function getStatusBadge($statusCode)
    {
        $status = '-';
        if (!empty($statusCode)) {
            $class = 'btn-success';
            if ($statusCode >= 400) {
                $class = 'btn-warning';
            }
            if ($statusCode === 401) {
                $class = 'btn-danger';
            }
            if ($statusCode >= 500) {
                $class = 'btn-danger';
            }
            $status = '<span class="btn btn-primary btn-sm ' . $class . '">' . $statusCode . '</span>';
        }
        return $status;
    }
    
    /**
     * @return string
     */
    public function getNavbar(): string
    {
        return '
        <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
            <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">SecureReport</a>
            <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" aria-controls="sidebarMenu" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </header>';
    }
}
