<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;

use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ParserCustomerService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ParserCustomerContractsService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
        private ParserContractPageService $parserContractPageService,
        private ParserCustomerPageService $parserCustomerPageService
    ) {
    }

    public function parseByInn($inn)
    {
        $customer = $this->parserCustomerPageService->parseByInn($inn);

        return $this->parseCustomerContractsPage($customer->contractsLink);
    }

    private function parseCustomerContractsPage($link)
    {
        if (!isset($link)) {
            return null;
        }
        $domContracts = $this->zakupkiHttpClient->getDom($link);

        $contracts = [];
        $pages = $domContracts->find('.pages')[0] ?? null;


        if ($pages !== null) {
            $pagination = $pages->find('.page') ?? null;
            $pageContracts = (int)$pagination[count($pagination) - 1]->find('a')[0]->getAttribute('data-pagenumber');
        } else {
            $pageContracts = 1;
        }
        if ($pageContracts === 20) {
            $pageContracts = 100;
        }
        $emptyPageCount = 0;

        dump('Find ' . $pageContracts . ' page customer contracts');

        for ($iContract = 1; $iContract <= $pageContracts; $iContract++) {
            if ($iContract > 1) {
                dump('go to ' . $iContract);
                $newLink = str_replace('&pageNumber=1', ('&pageNumber=' . $iContract), $link);
                dump(Carbon::now()->format('H:i:s') . ') Load page ' . $newLink);

                $domContracts = $this->zakupkiHttpClient->getDom($newLink);
            }

            $customerContracts = $domContracts->find('.search-registry-entry-block');
            dump('Find ' . count($customerContracts) . ' contracts');
            if ($emptyPageCount === 3) {
                break;
            }
            if (count($customerContracts) === 0) {
                dump('empty page ' . $emptyPageCount);
                $emptyPageCount++;
                continue;
            }
            $emptyPageCount = 0;
            $index = 1;
            foreach ($customerContracts as $contractItem) {

                dump('Parse contract ' . $index++ . '/' . count($customerContracts));

                $contractBlock = $contractItem->find('.registry-entry__header-mid__number')[0]->find('a')[0];

                $contract = $this->parserContractPageService->parseContractPage(self::HOST . $contractBlock->getAttribute('href'));

                $contracts [] = $contract;
            }
        }
        return $contracts;
    }

}
