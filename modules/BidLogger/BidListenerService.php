<?php

declare(strict_types=1);


namespace Modules\BidLogger;

use App\Service\Logging\LogService;
use App\Utils\HttpClient\HttpRequestExecuted;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Queue\Events\JobQueued;

/**
 * Class BidListenerService
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class BidListenerService
{
    public static function enable($bidId)
    {
        if (! defined('BID_PROCESS')) {
            define('BID_PROCESS', $bidId);
        }
    }
    public static function listen()
    {
        app()->events->listen(MessageLogged::class, function (MessageLogged $logged) {
            if (!defined('BID_PROCESS')) {
                return;
            }
            $log = [
                'message' => $logged->message,
                'context' => $logged->context,
                'level' => $logged->level,
            ];
            BidLog::logData(BID_PROCESS, 'Log ' . $logged->level, $log);
        });
        app()->events->listen(HttpRequestExecuted::class, function (HttpRequestExecuted $request) {
            if (!defined('BID_PROCESS')) {
                return;
            }
            $data = [
                'time' => $request->time,
                'method' => $request->method,
                'startTime' => $request->startTime,
                'meta' => [
                    'url' => $request->url,
                    //'data' => (new LogService())->transform($request->data),
                ],
            ];
            BidLog::logData(BID_PROCESS, 'External HTTP request ' . $request->method . ' ' . $request->url, $data);
        });

        app()->events->listen(MessageSending::class, function (MessageSending $mail) {
            if (!defined('BID_PROCESS')) {
                return;
            }
            $mailLog = [
                'text' => $mail->message->getTextBody(),
                'subject' => $mail->message->getSubject(),
                'to' => $mail->message->getTo(),
            ];
            BidLog::logData(BID_PROCESS, 'Email send', $mailLog);
        });

        app()->events->listen(JobQueued::class, function (JobQueued $jobQueued) {
            if (!defined('BID_PROCESS')) {
                return;
            }
            $jobLog = [
                'type' => 'queued',
                'id' => $jobQueued->id,
                'job' => $jobQueued->job,
            ];
            BidLog::logData(BID_PROCESS, 'Dispatch job', $jobLog);
        });
    }
}
