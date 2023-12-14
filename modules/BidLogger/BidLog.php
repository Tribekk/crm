<?php

namespace Modules\BidLogger;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use stdClass;
use const \PROCESS_UUID;

/**
 * Class BidLog
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class BidLog
{
    /**
     * Отдать содержимое лог-файла
     *
     * @param string $bidId
     *
     * @return string|null
     */
    public static function getLog(string $bidId): ?string
    {
        if (!Storage::disk('local')->exists("bids/{$bidId}/history.log")) {
            return null;
        }
        return Storage::disk('local')->get("bids/{$bidId}/history.log");
    }

    /**
     * Запись в лог для группы заявок
     *
     * @param                $bidIdList
     * @param string         $title
     * @param array|stdClass $data
     *
     * @return void
     */
    public static function logGroup($bidIdList, string $title = '', array|stdClass $data = []): void
    {
        foreach ($bidIdList as $bidId) {
            self::append($bidId, $title, $data);
        }
    }

    /**
     * Зафиксировать событие в лог
     *
     * @param string         $bidId ID Заявки
     * @param string         $title Наименование события
     * @param array|stdClass $data  Данные
     *
     * @return void
     */
    public static function log(string $bidId, string $title = '', array|stdClass $data = []): void
    {
        self::append($bidId, $title, $data);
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
            $i = 0;
            foreach ($data['data']['attachedFiles'] as $file) {
                $data['data']['attachedFiles'][$i] = $convertFile($file);
                $i++;
            }
        }

        if (isset($data['data']['files'])) {
            $i = 0;
            foreach ($data['data']['files'] as $file) {
                $data['data']['files'][$i] = $convertFile($file);
                $i++;
            }
        }

        self::append($bidId, 'request: ' . $request->method(), $data);
    }

    /**
     * @param $bidId
     * @param $title
     * @param $data
     *
     * @return void
     */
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

    /**
     * Записать лог-файл
     *
     * @param string         $bidId ID заявки
     * @param string         $title Наименование события
     * @param array|stdClass $data  Данные
     *
     * @return void
     */
    private static function append(string $bidId, string $title, array|stdClass $data = []): void
    {
        Storage::disk('local')->makeDirectory('bids/' . $bidId);
        $file = Storage::disk('local')->path('bids/' . $bidId . '/history.log');

        $log = [
            Carbon::now()->format('Y-m-d H:i:s.u'),
            PROCESS_UUID,
            $title,
            json_encode($data, JSON_UNESCAPED_UNICODE),
            json_encode([
                'userId' => Auth::id() ?? null,
                'ip' => \request()->ip() ?? null,
                'user-agent' => \request()->userAgent() ?? null,
            ], JSON_UNESCAPED_UNICODE),
        ];

        file_put_contents($file, implode(' | ', $log) . PHP_EOL . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}
