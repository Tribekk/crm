<?php

namespace Modules\Profiler\Service;

use App\Service\Logging\LogService;
use Carbon\Carbon;
use Illuminate\Http\Client\Events\ConnectionFailed;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Cache\Events\CacheHit;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Queue\Events\JobQueued;
use Illuminate\Cache\Events\KeyWritten;
use Illuminate\Support\Facades\Storage;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Mail\Events\MessageSending;
use Modules\Telegram\Logger\TelegramLogger;
use Illuminate\Database\Events\QueryExecuted;
use App\Utils\HttpClient\HttpRequestExecuted;
use Illuminate\Contracts\Foundation\Application;
use Modules\Telegram\Logger\Template\ErrorTgTemplate;

/**
 * Class DebugbarEngine
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class Profiler
{
    /**
     * The Laravel application instance.
     *
     * @var \Illuminate\Foundation\Application
     */
    protected $app;

    protected Analyze $analyze;
    private LogService $logService;
    /**
     * @param Application $app
     */
    public function __construct($app = null)
    {
        if (!$app) {
            $app = app();   //Fallback when $app is not given
        }
        $this->app = $app;
        $this->logService = new LogService();
        Analyze::getInstance()->projectDir = str_replace('/public', '', $_SERVER['DOCUMENT_ROOT']);
    }

    /**
     * Enable the profiler
     */
    public function isEnabled()
    {
        return config('profiler.enabled');
        /*$debugMode = Cookie::get('profiler.debug-mode') ?? false;
        
        return config('profiler.enabled') && $debugMode == 'true';*/
    }

    public function isEnabledForHttp()
    {
        $debugMode = Cookie::get('profiler_debug-mode') ?? false;

        return config('profiler.enabled') && $debugMode == 'true';
    }

    /**
     * Boot the profiler
     */
    public function boot()
    {
        Analyze::getInstance()->startTime = request()->server('REQUEST_TIME_FLOAT');

        if (!$this->isEnabled()) {
            return;
        }

        $this->app->booted(
            function () {
                $time = microtime(true) - Analyze::getInstance()->startTime;
                Analyze::getInstance()->bootTime = $time;
                $data = [
                    'type' => 'boot',
                    'title' => 'App booted',
                    'startTime' => Analyze::getInstance()->startTime,
                    'time' => $time,
                ];
                Breadcrumbs::add($data);
            }
        );

        if ($this->isEnabledForHttp()) {
            $this->app[Kernel::class]->pushMiddleware(HttpInject::class);
        }

        $this->app->events->listen(QueryExecuted::class, function (QueryExecuted $query) {
            $time = 0;
            if ($query->time !== null) {
                $time = $query->time / 1000.0;
            }
            try {
                $query = vsprintf(str_replace(['?'], ['\'%s\''], $query->sql), $query->bindings);
                $meta = [
                    'query' => $query,
                ];
            } catch (\Throwable) {
                $meta = [
                    'query' => $query->sql,
                    'bindings' => $query->bindings,
                ];
            }
            $data = [
                'type' => 'sql',
                'title' => 'SQL query',
                'level' => 'system',
                'time' => $time,
                'startTime' => microtime(true) - $time,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 50)),
                'meta' => $meta,
            ];

            Breadcrumbs::add($data);
        });

        $this->app->events->listen(HttpRequestExecuted::class, function (HttpRequestExecuted $request) {
            $data = [
                'type' => 'http',
                'title' => 'HTTP query',
                'level' => 'system',
                'time' => $request->time,
                'method' => $request->method,
                'startTime' => $request->startTime,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => [
                    'url' => $request->url,
                    'data' => $request->data,
                ],
            ];
            Breadcrumbs::add($data);
        });
        
        $this->app->events->listen(ResponseReceived::class, function (ResponseReceived $request) {
            $requestBody = json_decode($request->request->body(), true);
            // является ли ответ файлом
            $isFile = $request->response->header('Content-Disposition')
                && str_contains($request->response->header('Content-Disposition'), 'filename=');
            $responseContent = $isFile
                ? ['fileContent' => $request->response->body()]
                : json_decode($request->response->body(), true);
            
            $data = [
                'type' => 'http',
                'title' => 'HTTP query',
                'level' => 'system',
                'time' => $request->response->transferStats->getTransferTime(),
                'method' => $request->request->method(),
                'startTime' => microtime(true),
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => [
                    'url' => $request->request->url(),
                    'status' => $request->response->status(),
                    'data' => [
                        'body' => $requestBody !== null ? $this->logService->transform($requestBody) : [],
                    ],
                    'response' => $responseContent !== null ? $this->logService->transform($responseContent) : [],
                ],
            ];
            Breadcrumbs::add($data);
        });
        $this->app->events->listen(ConnectionFailed::class, function (ConnectionFailed $request) {
            $requestBody = json_decode($request->request->body(), true);
            $data = [
                'type' => 'http',
                'title' => 'HTTP query',
                'level' => 'system',
                'method' => $request->request->method(),
                'startTime' => microtime(true),
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => [
                    'url' => $request->request->url(),
                    'data'=>[
                        'body' => $requestBody !== null ? json_encode($this->logService->transform($requestBody), JSON_UNESCAPED_UNICODE) : '[]',    
                    ]
                    
                ],
            ];
            Breadcrumbs::add($data);
        });

        app()->events->listen(MessageSending::class, function (MessageSending $mail) {
            
            $data = [
                'text' => $mail->message->getBody(),
                'subject' => $mail->message->getSubject(),
                'to' => $mail->message->getTo(),
                
                'type' => 'mail',
                'title' => 'Mail sending',
                'level' => 'system',
                'startTime' => microtime(true),
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
            ];
            Breadcrumbs::add($data);
        });

        $this->app->events->listen(MessageLogged::class, function (MessageLogged $logged) {
            $log = [
                'message' => $logged->message,
                'context' => $logged->context,
                'level' => $logged->level,
            ];
            $data = [
                'type' => 'log',
                'level' => 'system',
                'title' => 'Logged',
                'startTime' => microtime(true),
                'time' => 0,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => $log,
            ];
            Breadcrumbs::add($data);
            Analyze::getInstance()->logs [] = $log;
        });

        $this->app->events->listen(MessageSending::class, function (MessageSending $mail) {
            $mailLog = [
                'text' => $mail->message->getTextBody(),
                'subject' => $mail->message->getSubject(),
                'to' => $mail->message->getTo(),
            ];
            $data = [
                'type' => 'mail',
                'level' => 'system',
                'title' => 'Mail Sending',
                'startTime' => microtime(true),
                'time' => 0,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => $mailLog,
            ];
            Breadcrumbs::add($data);
        });

        $this->app->events->listen(CacheHit::class, function (CacheHit $cacheHit) {
            $cacheLog = [
                'type' => 'hit',
                'key' => $cacheHit->key,
                /*'value' => $cacheHit->value,*/
                'tags' => $cacheHit->tags,
            ];
            $data = [
                'type' => 'cache',
                'level' => 'system',
                'title' => 'Cache hit',
                'startTime' => microtime(true),
                'time' => 0,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => $cacheLog,
            ];
            Breadcrumbs::add($data);
        });

        $this->app->events->listen(KeyWritten::class, function (KeyWritten $cacheHit) {
            $cacheLog = [
                'type' => 'put',
                'key' => $cacheHit->key,
                /*'value' => $cacheHit->value,*/
                'tags' => $cacheHit->tags,
            ];
            $data = [
                'type' => 'cache',
                'level' => 'system',
                'title' => 'Cache put',
                'startTime' => microtime(true),
                'time' => 0,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => $cacheLog,
            ];
            Breadcrumbs::add($data);
        });

        $this->app->events->listen(JobQueued::class, function (JobQueued $jobQueued) {
            $cacheLog = [
                'type' => 'queued',
                'id' => $jobQueued->id,
                'job' => $jobQueued->job,
            ];
            $data = [
                'type' => 'jobs',
                'level' => 'system',
                'title' => 'Job Queued',
                'startTime' => microtime(true),
                'time' => 0,
                'stacktrace' => self::prepareTrace(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS | DEBUG_BACKTRACE_PROVIDE_OBJECT, 20)),
                'meta' => $cacheLog,
            ];
            Breadcrumbs::add($data);
        });
    }

    public static function prepareTrace($backtrace, $excludeVendor = true)
    {
        $resultStackTrace = [];
        foreach ($backtrace as $index => $trace) {
            if (!isset($trace['file'])) {
                continue;
            }

            if ($excludeVendor && preg_match('/\/vendor\//', $trace['file'])) {
                continue;
            }

            $resultStackTrace[] = [
                'file' => str_replace(Analyze::getInstance()->projectDir, '', $trace['file']),
                'vendor' => preg_match('/vendor\//', $trace['file']),
                'line' => $trace['line'],
            ];
        }
        return $resultStackTrace;
    }

    public function __destruct()
    {
        if (WORKER_PROCESS) {
            return;
        }
        $analyze = Analyze::getInstance()->getAnalyze();

        if ($analyze['executedTime'] > config('profiler.maxExecutedTime')) {
            $hash = Str::random(12);
            Log::debug('Profiler trace ' . request()->getRequestUri() . ' time ' . round($analyze['executedTime'], 3) . 's hash ' . $hash);

            $fileName = $hash . '.json';

            Storage::put('profiler/' . $fileName, json_encode($analyze, JSON_UNESCAPED_UNICODE));
            ErrorTgTemplate::handle(
                '⚠️ Profiler trace ' . request()->getRequestUri() . ' time *' . round($analyze['executedTime'], 3) . '* s' . PHP_EOL . PHP_EOL .
                '[Профилировщик](https://lk.yofin.ru:9000/dev/profiler/' . $hash . ')' . PHP_EOL . PHP_EOL
            );
            return;
        }

        $debugModeLogger = Cookie::get('profiler.debug-mode-logger') ?? false;
        if (config('profiler.enabled') && $debugModeLogger == 'true') {
            Log::debug(
                'Profiler trace ' . request()->getRequestUri() . ' time ' . round($analyze['executedTime'], 3) . 's',
                ['debug' => json_encode($analyze, JSON_UNESCAPED_UNICODE)]
            );
        }
    }
}
