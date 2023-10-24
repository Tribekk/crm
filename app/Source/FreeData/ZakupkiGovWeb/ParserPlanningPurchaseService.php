<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;

use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ParserPlanningPurchaseService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ParserPlanningPurchaseService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
    ) {
    }

    public function parsePlanningPurchasePage($link)
    {
        $planningPurchase = new \stdClass();
        $planningPurchase->link = $link;
        $domPurchase = $this->zakupkiHttpClient->getDom($link);

        if ($domPurchase === null){
            return null;
        }

        /*$listInfo = $domPurchase->find('div.cardMainInfo__section');

        foreach ($listInfo as $item) {
            if ($title === 'Заказчик') {
                $customerLink = self::HOST . $valueBlock->find('a')[0]->getAttribute('href');
                dd($customerLink);
                $lot->nameObjectPurchase = $value;
            }
        }*/

        $listInfo = $domPurchase->find('section.blockInfo__section');
        foreach ($listInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.section__title')[0];
            $title = $titleBlock->innerHtml;

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.section__info')[0];
            $value = $valueBlock->innerHtml;

            if ($title === 'Наименование Заказчика') {
                $planningPurchase->customerLink = self::HOST . $valueBlock->find('a')[0]->getAttribute('href');
            }
            if ($title === 'Финансовый год планирования') {
                $planningPurchase->financialYearPlanning = trim($value);
            }

            if ($title === 'Финансовый год планирования') {
                $planningPurchase->planningPeriod = Carbon::parse(trim($value))->format('Y-m-d');
            }
            if ($title === 'Дата утверждения плана-графика закупок') {
                preg_match('/^(\d\d\.\d\d\.\d\d\d\d)/', trim($value), $match);
                $value = $match[1] ?? null;

                $planningPurchase->dateApprovalPlane = Carbon::parse($value)->format('Y-m-d');
            }

            if ($title === 'Дата размещения плана-графика закупок') {
                $planningPurchase->datePublishPlane = Carbon::parse(trim($value))->format('Y-m-d');
            }

            if ($title === 'Статус') {
                $planningPurchase->status = $value;
            }

        }

        return $planningPurchase;
    }
}
