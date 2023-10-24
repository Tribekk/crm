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
class ParserCustomerPageService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
    ) {
    }

    public function parseByInn($inn)
    {
        $searchPageUrl = 'https://zakupki.gov.ru/epz/organization/search/results.html?searchString=' . $inn . '&morphology=on&search-filter=Дате+размещения&fz94=on&fz223=on&F=on&S=on&M=on&NOT_FSM=on&registered94=on&notRegistered=on&sortBy=NAME&pageNumber=1&sortDirection=false&recordsPerPage=_10&showLotsInfoHidden=false';
        $dom = new Dom;
        dump(Carbon::now()->format('H:i:s') . ') Load page ' . $searchPageUrl);

        $client = new Client();
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
            'Cookie' => '_gb_id=6231452183600183468; fbb_s=1; fbb_u=1692475431; sessid=16a00b023be3da1da2753a0dfc0317ba'
        ];

        $response = $client->get($searchPageUrl, [
            'headers' => $headers
        ])->getBody()->getContents();

        $dom->loadStr($response);

        $customerBlock = $dom->find('.search-registry-entry-block')[0];
        $customerLink = $customerBlock->find('.registry-entry__header-mid__number')[0]->find('a')[0];

        if ($customerLink->getAttribute('href') !== null) {
            $customer = $this->parseCustomerPage(self::HOST . $customerLink->getAttribute('href'));
        } elseif ($customerLink->getAttribute('onclick') !== null) {
            $links = explode(',', $customerLink->getAttribute('onclick'));
            // $links[1] 223
            // $links[2] 44
            $customer = $this->parseCustomerPage(self::HOST . trim(str_replace(['\'',')'],'',$links[2])));
        }

        return $customer;
    }

    public function parseCustomerPage($link)
    {
        dump(Carbon::now()->format('H:i:s') . ') parseCustomerPage ' . $link);
        $parts = parse_url($link);
        parse_str($parts['query'], $query);

        $customer = new \stdClass();
        $customer->organizationCode44 = $query['organizationCode'] ?? $query['organizationId'] ?? null;
        $customer->organizationCode223 = $query['agencyId'] ?? null;
        if (!empty($customer->organizationCode44)) {
            $customer->link_44 = $link;
        }
        if (!empty($customer->organizationCode223)) {
            $customer->link_223 = $link;
        }

        $domCustomer = new Dom;

        dump(Carbon::now()->format('H:i:s') . ') Load page ' . $link);

        $client = new Client();
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 YaBrowser/23.7.0.2562 Yowser/2.5 Safari/537.36',
            'Cookie' => '_gb_id=6231452183600183468; fbb_s=1; fbb_u=1692475431; sessid=16a00b023be3da1da2753a0dfc0317ba'
        ];

        $response = $client->get($link, [
            'headers' => $headers
        ])->getBody()->getContents();

        $domCustomer->loadStr($response);

        $customerCard = $domCustomer->find('.registry-entry__form')[0]->find('.col-md-auto');
        foreach ($customerCard as $item) {
            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $titleBlock */
            $titleBlock = $item->find('.registry-entry__body-title')[0];

            if ($titleBlock === null) {
                continue;
            }
            $title = trim($titleBlock->innerHtml);

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $valueBlock */
            $valueBlock = $item->find('.registry-entry__body-value')[0];
            $value = trim($valueBlock->innerHtml);

            if ($title === 'ОГРН') {
                $customer->ogrn = $value;
            }
            if ($title === 'ИНН') {
                $customer->inn = $value;
            }
            if ($title === 'КПП') {
                $customer->kpp = $value;
            }
        }

        $customerLinks = $domCustomer->find('.href-block')[0]->find('.href');

        foreach ($customerLinks as $customerLink) {
            $link = $customerLink->find('a')[0];

            if ($link->innerHtml === 'Закупки') {
                $customer->purchasesLink = self::HOST . $link->getAttribute('href');
                $customer->purchasesLink = str_replace('&recordsPerPage=_10', '&recordsPerPage=_50', $customer->purchasesLink);
            }

            if ($link->innerHtml === 'Договоры') {
                $customer->dogovorLink = self::HOST . $link->getAttribute('href');
                $customer->dogovorLink = str_replace('&recordsPerPage=_10', '&recordsPerPage=_50', $customer->dogovorLink);
            }

            if ($link->innerHtml === 'Контракты') {
                $customer->contractsLink = self::HOST . $link->getAttribute('href');
                $customer->contractsLink = str_replace('&recordsPerPage=_10', '&recordsPerPage=_50', $customer->contractsLink);
            }
        }

        /** @var \PHPHtmlParser\Dom\Node\Collection $customerInfo */
        /*if ($domCustomer->find('#tab-info')[0] === null) {
            return $customer;
        }*/

        //$customerInfo = $domCustomer->find('#tab-info')[0]->find('section.blockInfo__section');
        $customerInfo = $domCustomer->find('section.blockInfo__section');
        foreach ($customerInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.section__title')[0];

            if ($titleBlock === null) {
                continue;
            }
            $title = trim($titleBlock->innerHtml);

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.section__info')[0];
            $value = trim($valueBlock->innerHtml);

            if ($title === 'Дата присвоения ИКУ') {
                $customer->dateReg = Carbon::parse($value)->format('Y-m-d');
            }
            if ($title === 'ИКУ') {
                $customer->iku = $value;
            }
        }

        $customerInfo = $domCustomer->find('section.blockInfo__section');

        if ($customerInfo->count() === 0) {
            return $customer;
        }

        foreach ($customerInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.section__title')[0];

            if ($titleBlock === null) {
                continue;
            }
            $title = trim($titleBlock->innerHtml);
dump($title);
            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.section__info')[0];
            $value = trim($valueBlock->innerHtml);

            if ($title === 'Полное наименование') {
                $customer->fullName = html_entity_decode($value);
            }
            if ($title === 'Сокращенное наименование') {
                $customer->shortName = html_entity_decode($value);
            }
            if ($title === 'ИНН') {
                $customer->inn = $value;
            }
            if ($title === 'КПП') {
                $customer->kpp = $value;
            }
            if ($title === 'Телефон') {
                $customer->phone = $value;
            }
            if ($title === 'ОГРН') {
                $customer->ogrn = $value;
            }
            if ($title === 'ОКТМО') {
                $customer->oktmo = $value;
            }
            if ($title === 'Место нахождения') {
                $customer->address = html_entity_decode($value);
            }
            if ($title === 'Дата регистрации') {
                $customer->dateReg = $value;
            }
            if ($title === 'Код по Сводному реестру') {
                $customer->sr = $value;
            }
            if ($title === 'Код по ОКПО') {
                $customer->okpo = $value;
            }
            if ($title === 'Код по ОКАТО') {
                $customer->okato = $value;
            }
            if ($title === 'ИКУ') {
                $customer->iku = $value;
            }
            if ($title === 'ИКО') {
                $customer->iko = $value;
            }
        }

        $blocks = $domCustomer->find('.row.blockInfo');
        foreach ($blocks as $block) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $block->find('.blockInfo__title')[0];
            if ($titleBlock === null) {
                continue;
            }
            $title = $titleBlock->innerHtml;

            if ($title === 'Организационно-правовая форма организации') {
                $listInfo = $block->find('.blockInfo__section.section');
                foreach ($listInfo as $item) {

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $titleBlock = $item->find('.section__title')[0];
                    if ($titleBlock === null) {
                        continue;
                    }

                    $title = trim($titleBlock->innerHtml);

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $valueBlock = $item->find('.section__info')[0];
                    $value = trim($valueBlock->innerHtml);

                    if ($title === 'ИКУ') {
                        $customer->iku = $value;
                    }

                    if ($title === 'Дата присвоения ИКУ') {
                        $customer->dateIku = Carbon::parse($value)->format('Y-m-d');
                    }
                }
            }

            if ($title === 'Форма собственности организации') {
                $listInfo = $block->find('.blockInfo__section.section');
                foreach ($listInfo as $item) {

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $titleBlock = $item->find('.section__title')[0];
                    if ($titleBlock === null) {
                        continue;
                    }

                    $title = trim($titleBlock->innerHtml);

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $valueBlock = $item->find('.section__info')[0];
                    $value = trim($valueBlock->innerHtml);

                    if ($title === 'Код по ОКФС') {
                        $customer->okfs = $value;
                    }

                    if ($title === 'Наименование') {
                        $customer->okfsName = $value;
                    }
                }
            }

            if ($title === 'Организационно-правовая форма организации') {
                $listInfo = $block->find('.blockInfo__section.section');
                foreach ($listInfo as $item) {

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $titleBlock = $item->find('.section__title')[0];
                    if ($titleBlock === null) {
                        continue;
                    }

                    $title = trim($titleBlock->innerHtml);

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $valueBlock = $item->find('.section__info')[0];
                    $value = trim($valueBlock->innerHtml);

                    if ($title === 'Код по ОКОПФ') {
                        $customer->okopf = $value;
                    }

                    if ($title === 'Наименование') {
                        $customer->okopfName = $value;
                    }
                }
            }
        }

        return $customer;
    }
}
