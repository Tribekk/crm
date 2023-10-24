<?php

declare(strict_types=1);


namespace App\Source\FreeData\Fedresurs;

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
class FedResursBankrotService
{
    private const HOST = 'https://bankrot.fedresurs.ru';

    public function __construct()
    {
    }

    public function parse($inn)
    {
        $link = self::HOST . '/bankrupts?searchString=' . $inn;

        $client = new Client();
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
            'Host' => 'bankrot.fedresurs.ru',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
            'Referer' => $link,
            'Sec-Ch-Ua' => '"Not.A/Brand";v="8", "Chromium";v="114", "YaBrowser";v="23"',
            'Sec-Ch-Ua-Platform' => '"macOS"',
            'Cookie' => '_gb_id=6231452183600183468; fbb_s=1; fbb_u=1692475431; sessid=16a00b023be3da1da2753a0dfc0317ba'
        ];
        
        $response = $client->get('https://bankrot.fedresurs.ru/backend/cmpbankrupts?searchString=' . $inn . '&limit=15&offset=0', ['headers' => $headers])
            ->getBody()
            ->getContents();
        $json = json_decode($response);

        $bankrot = null;
        foreach ($json->pageData as $item) {
            if ($item->inn === $inn) {
                try
                {
                    $bankrot = new \stdClass();
                    $bankrot->link = 'https://fedresurs.ru/company/' . $item->guid;
                    $bankrot->guid = $item->guid;
                    $bankrot->inn = $item->inn;
                    $bankrot->ogrn = $item->ogrn ?? null;
                    $bankrot->name = $item->name;
                    $bankrot->status = $item->status;
                    $bankrot->isActive = $item->isActive;
                    $bankrot->lastCase = $item->lastLegalCase;
                } catch (\Throwable $exception){
                    Log::error('Fedresurs error',[$exception]);
                }
            }
        }

        //https://fedresurs.ru/backend/companies/960c960e-6c1d-4f9c-b58a-332f02b4764d

        // Дела о банкротстве лиц
        //https://fedresurs.ru/backend/companies/960c960e-6c1d-4f9c-b58a-332f02b4764d/publications?limit=15&offset=0&searchCompanyEfrsb=false&searchAmReport=true&searchFirmBankruptMessage=true&searchFirmBankruptMessageWithoutLegalCase=false&searchSfactsMessage=false&searchSroAmMessage=false&searchTradeOrgMessage=false


        return $bankrot;
    }

}
