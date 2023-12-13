<?php

namespace Modules\BidLogger;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use const \PROCESS_UUID;

/**
 * Class BidLog
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class BidLog
{
    public static function logGroup($bidIdList, $title = '', $data = [])
    {
        $request = \request();
        $info = [
            'userId' => Auth::id() ?? null,
            'ip' => $request->ip() ?? null,
            'user-agent' => $request->userAgent() ?? null,
        ];
        if (defined('CLIENT_PROCESS_UUID')) {
            $info['client_process_uuid'] = CLIENT_PROCESS_UUID;
        }

        foreach ($bidIdList as $bidId) {
            self::append(
                $bidId,
                '[' . Carbon::now()->format('Y-m-d H:i:s.u') . '] |' . PROCESS_UUID . '|: ' . $title . ': info: ' . json_encode($info, JSON_UNESCAPED_UNICODE) . ' data: ' . json_encode($data, JSON_UNESCAPED_UNICODE)
            );
        }
    }

    /**
     * @param string $bidId             ID Заявки
     * @param string $title             Наименование события
     * @param array  $data              Данные
     *
     * @return void
     */
    public static function log($bidId, $title = '', $data = []): void
    {
        $request = \request();
        $info = [
            'userId' => Auth::id() ?? null,
            'ip' => $request->ip() ?? null,
            'user-agent' => $request->userAgent() ?? null,
        ];

        self::append(
            $bidId,
            '[' . Carbon::now()->format('Y-m-d H:i:s.u') . '] |' . PROCESS_UUID . '|: ' . $title . ': info: ' . json_encode($info, JSON_UNESCAPED_UNICODE) . ' data: ' . json_encode($data, JSON_UNESCAPED_UNICODE)
        );
    }

    public static function logRequest($bidId, Request $request)
    {
        $data = [
            'uri' => $request->getRequestUri(),
            'userId' => Auth::id(),
            'ip' => $request->ip(),
            'user-agent' => $request->userAgent(),
            'data' => $request->all(),
        ];
        // file  attachedFiles

        $convertFile = function ($file) {
            if ($file instanceof UploadedFile) {
                return [
                    'name' => $file->getBasename(),
                    'originalName' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mimeType' => $file->getMimeType(),
                ];
            }
            return $file;
        };

        if (isset($data['data']['file'])) {
            $data['data']['file'] = $convertFile($data['data']['file']);
        }

        if (isset($data['data']['attachedFiles'])) {
            foreach ($data['data']['attachedFiles'] as $key => $file) {
                $data['data']['attachedFiles'][$key] = $convertFile($file);
            }
        }

        if (isset($data['data']['files'])) {
            foreach ($data['data']['files'] as $key => $file) {
                $data['data']['files'][$key] = $convertFile($file);
            }
        }

        self::append(
            $bidId,
            '[' . Carbon::now()->format('Y-m-d H:i:s.u') . '] |' . PROCESS_UUID . '|: request: ' . $request->method() . ' ' . json_encode($data, JSON_UNESCAPED_UNICODE)
        );
    }

    public static function logData($bidId, $title = '', $data = [])
    {
        self::append(
            $bidId,
            '[' . Carbon::now()->format('Y-m-d H:i:s.u') . '] |' .
            PROCESS_UUID . '|: ' .
            $title .
            ' data: ' . json_encode($data, JSON_UNESCAPED_UNICODE)
        );
    }

    private static function append($bidId, $content)
    {
        Storage::disk('local')->makeDirectory('bids/' . $bidId);

        $file = Storage::disk('local')->path('bids/' . $bidId . '/history.log');
        file_put_contents($file, $content . PHP_EOL . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}
