<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;


/**
 * Class MetricsController
 *
 * @package App\Http\Controllers\Admin
 */
final class MetricsController
{

    /**
     * Получить список доступных продуктов
     *
     * @return JsonResponse
     */
    public function getYandexMetrics()
    {
        $guzzleClient = new Client();
        $id = config('project.metric.yandex.id');
        $monthStat = $guzzleClient->get(
            "https://api-metrika.yandex.net/stat/v1/data/bytime.csv?date1=30daysAgo&date2=today&ids=$id&metrics=ym:s:visits,ym:s:users&dimensions=ym:s:TrafficSource&group=day&filters=ym:s:isRobot=='No'&limit=100",
            [
                'headers' => [
                    'Authorization' => 'Bearer y0_AgAAAAAkm5uIAArbxwAAAADyngRSUCt_vDymRkeMYH5juRpOz6998nQ',
                ]
            ]
        )->getBody()->getContents();

        // Отчет «Браузеры»
        $guzzleClient = new Client();
        $id = config('project.metric.yandex.id');
        $browsers = $guzzleClient->get(
            "https://api-metrika.yandex.net/stat/v1/data.csv?preset=tech_platforms&dimensions=ym:s:browser&id=$id",
            [
                'headers' => [
                    'Authorization' => 'Bearer y0_AgAAAAAkm5uIAArbxwAAAADyngRSUCt_vDymRkeMYH5juRpOz6998nQ',
                ]
            ]
        )->getBody()->getContents();

        // Отчет «Источники, сводка»
        $guzzleClient = new Client();
        $id = config('project.metric.yandex.id');
        $source = $guzzleClient->get(
            "https://api-metrika.yandex.net/stat/v1/data.csv?preset=sources_summary&id=$id",
            [
                'headers' => [
                    'Authorization' => 'Bearer y0_AgAAAAAkm5uIAArbxwAAAADyngRSUCt_vDymRkeMYH5juRpOz6998nQ',
                ]
            ]
        )->getBody()->getContents();

        $toArray = function ($csvData) {
            $lines = explode(PHP_EOL, $csvData);
            $array = array();
            foreach ($lines as $line) {
                $array[] = str_getcsv($line, ',');
            }
            return $array;
        };


        return ApiResponse::success([
            'monthStat' => $toArray($monthStat),
            'browsers' => $toArray($browsers),
            'source' => $toArray($source)
        ]);
    }

}
