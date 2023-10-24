<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;


use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ParserCustomerPageService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ParserRnpService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ParserRnpCardPageService $parserRnpCardPageService
    ) {
    }

    public function parseByInn($inn)
    {
        $searchPageUrl = 'https://zakupki.gov.ru/epz/dishonestsupplier/search/results.html?searchString=' . $inn . '&morphology=on&search-filter=Дате+размещения&sortBy=UPDATE_DATE&pageNumber=1&sortDirection=false&recordsPerPage=_100&showLotsInfoHidden=false&fz94=on&fz223=on&ppRf615=on';
        $dom = new Dom;

        $client = new Client();
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
            'Cookie' => '_gb_id=6231452183600183468; fbb_s=1; fbb_u=1692475431; sessid=16a00b023be3da1da2753a0dfc0317ba'
        ];

        $response = $client->get($searchPageUrl, [
            'headers' => $headers
        ])->getBody()->getContents();

        $dom->loadStr($response);

        $rnpBlock = $dom->find('.search-registry-entry-block')[0];
        if ($rnpBlock === null){
            return null;
        }
        $rnpLink = $rnpBlock->find('.registry-entry__header-mid__number')[0]->find('a')[0];

        $rpn = $this->parserRnpCardPageService->parseByLink( $rnpLink->getAttribute('href'));


        return $rpn;
    }

    public function parseAll()
    {
    }
}
