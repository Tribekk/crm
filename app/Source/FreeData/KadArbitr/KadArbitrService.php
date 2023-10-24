<?php

declare(strict_types=1);

namespace App\Source\FreeData\KadArbitr;

use App\Source\FreeData\ZakupkiGovWeb\ZakupkiHttpClient;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use PHPHtmlParser\Dom;

/**
 * Class ParserCustomerService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class KadArbitrService
{
    private const HOST = 'https://kad.arbitr.ru';

    public function __construct()
    {
    }


    public function parse($inn)
    {
        $link = self::HOST . '/Kad/SearchInstances';

        $client = new Client();
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
            'Referer' => 'https://kad.arbitr.ru/',
            'Sec-Ch-Ua' => '"Not.A/Brand";v="8", "Chromium";v="114", "YaBrowser";v="23"',
            'Sec-Ch-Ua-Platform' => '"macOS"',
            'Cookie' => '__ddg1_=oxjysmlqHlMs6yDajHHV; CUID=1122de4f-21b5-435f-bf18-9cfb0e1ca310:gNF0eE6R8c3FCeG4Nj0tYA==; _ga=GA1.2.1490241273.1692175236; _ym_uid=1692175236241712722; _ym_d=1692175236; tmr_lvid=bd581757cb5e9667b041be10af7869e7; tmr_lvidTS=1692175237035; ASP.NET_SessionId=mqu02iwsvgfua3wlzbmqlznf; _gid=GA1.2.610892238.1695225052; pr_fp=783e91a22c513762314802e545aebad6ef8a534c9ef31cdf7f7958f0dc9bb47d; _ym_isad=1; rcid=f159f87e-363b-4f9f-880e-73fa5c72eb15; KadLVCards=%d0%9056-71557%2f2016~%d0%9056-16397%2f2017~%d0%9056-84636%2f2017; wasm=c070c3a0eb96f611f4d8a20d215e6be6; _gat=1; _gat_FrontEndTracker=1; _dc_gtm_UA-157906562-1=1; tmr_detect=1%7C1695227134855; _ga_Q2V7P901XE=GS1.2.1695225052.3.1.1695227134.0.0.0; _ga_9582CL89Y6=GS1.2.1695225052.3.1.1695227134.60.0.0; _ga_EYS41HMRV3=GS1.2.1695225052.3.1.1695227134.60.0.0'
        ];
        try {
            $response = $client->get('https://kad.arbitr.ru/', ['headers'=>$headers]);

            $response = $client->post($link, [
                'headers' => $response->getHeaders(),
                'json' => [
                    "Page" => 1,
                    "Count" => 25,
                    "Courts" => [],
                    "DateFrom" => null,
                    "DateTo" => null,
                    "Sides" => [
                        [
                            "Name" => $inn,
                            "Type" => -1, // -1 ВСЕ / 1 ответчик / 0 Истец
                            "ExactMatch" => false
                        ]
                    ],
                    "Judges" => [],
                    "CaseNumbers" => [],
                    "WithVKSInstances" => false

                ]
            ])
                ->getBody()
                ->getContents();
        } catch (\Throwable $exception){
            Log::error('kad.arbitr', [$exception]);
            return null;
        }
        
        $dom = new Dom;
        $dom->loadStr($response);

        $arbitr = [
            'totalCount' => 0,
            'list' => [],
        ];
        $arbitr['totalCount'] = $dom->find('#documentsTotalCount')[0]->getAttribute('value');

        $list = $dom->find('tr');

        foreach ($list as $item) {

            $object = new \stdClass();
            $columns = $item->find('td');
            $number = $columns[0]->find('.num_case')[0];
            $object->number = $number->innerhtml;
            $object->link = $number->getAttribute('href');
            
            //истец
            $object->plaintiff = html_entity_decode($columns[2]->find('strong')[0]->innerhtml);
            
            //ответчик
            $object->defendant = html_entity_decode($columns[3]->find('strong')[0]->innerhtml);
            
            $arbitr['list'] [] = $object;
        }


        return $arbitr;
    }
    

}
