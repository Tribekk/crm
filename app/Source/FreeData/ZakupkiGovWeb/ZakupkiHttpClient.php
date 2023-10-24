<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;

use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ZakupkiHttpClient
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ZakupkiHttpClient
{
    /**
     * @param $link
     *
     * @return null|Dom
     */
    public function getDom($link): ?Dom
    {

        $client = new Client();
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
            'Host' => 'zakupki.gov.ru',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
            'Referer' => $link,
            'Sec-Ch-Ua' => '"Not.A/Brand";v="8", "Chromium";v="114", "YaBrowser";v="23"',
            'Sec-Ch-Ua-Platform' => '"macOS"',
            'Cookie' => '_gb_id=6231452183600183468; fbb_s=1; fbb_u=1692475431; sessid=16a00b023be3da1da2753a0dfc0317ba'
        ];

        try {
            $response = $client->get($link, ['headers' => $headers])
                ->getBody()
                ->getContents();
            $dom = new Dom;

            $dom->loadStr($response);

            return $dom;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
