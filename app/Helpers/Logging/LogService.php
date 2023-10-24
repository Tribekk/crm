<?php

namespace App\Helpers\Service\Logging;

use Carbon\Carbon;
use Illuminate\Log\LogManager;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

use function auth;

class LogService
{
    /**
     * @param string       $message
     * @param array|object $data
     * @param string       $method
     *
     * @return void
     */
    public function logBigObject(string $message, array|object $data, string $method = 'debug'): void
    {
        $data = json_decode(json_encode($data, JSON_UNESCAPED_UNICODE), true);

        $transformedData = $this->transform($data);

        Log::$method($message, $transformedData);
    }

    /**
     * @param array $data
     *
     * @return array
     */
    public function transform(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $result[$key] = $this->transform($value);
            } else {
                $length = strlen($value);
                # Если больше килобайта
                if ($length > 1024) {
                    $value = 'Too big value: ' . number_format($length / 1024, 2, '.', ' ') . ' КБ';
                }
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /**
     * Логирование списка заявок
     *
     * @param $data
     *
     * @return void
     */
    public static function bidsListLog(LengthAwarePaginator $data)
    {
        $user = auth()->user();
        $bids = $data->map(function ($item) {
            return [
                'id' => $item->id,
                'number_request' => $item->number_request,
            ];
        })->toArray();
        $dt = Carbon::now()->format('Y-m-d');
        Log::build([
           'driver' => 'single',
           'path' => storage_path("logs/bids-list/{$dt}.log"),
        ])->info("user_id:{$user->id}", $bids);
    }
}
