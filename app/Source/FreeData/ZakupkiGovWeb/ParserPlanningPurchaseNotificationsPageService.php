<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;

use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ParserPlanningPurchaseNotificationsPageService
 * Парсер страницы со СПИСКОМ планируемых ЗАКУПКОК
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ParserPlanningPurchaseNotificationsPageService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
        private ParserPlanningPurchaseNotificationPageService $parserPlanningPurchaseNotificationPageService,
    ) {
    }

    public function parseNotifications($link)
    {
        // parse purchase notifications
        $notifications = new \stdClass();
        $notifications->link = $link;
        $notifications->items = [];

        $lotsPurchase = $this->zakupkiHttpClient->getDom($link);

        $lotsPaginate = $lotsPurchase->find('.general-pagination-block')[0];
        $lots = [];
        if ($lotsPaginate !== null) {

            $pages = $lotsPaginate->find('.page');

            $size = (int)$pages[count($pages) - 1]->find('a')[0]->getAttribute('data-pagenumber');
            dump('size = ' . $size);
            $totalItems = 10 * $size;
            dump('total items = ' . $totalItems);
            $totalPage = ceil($totalItems / 100);
            dump('total page = ' . $totalPage);

            $lots = [];
            for ($itemIndex = 0; $itemIndex < $totalPage; $itemIndex++) {
                $lotsFullLink = $lotsPaginate->getAttribute('data-base-url');
                $lotsFullLink = self::HOST . $lotsFullLink . 'itemIndex=' . $itemIndex . '&pageSize=100';

                $lotsList = $this->zakupkiHttpClient->getDom($lotsFullLink);

                $lots = array_merge($lots, $lotsList->find('.row')->toArray());
            }
        }

        $lotsTable = $lotsPurchase->find('#plan-graph-position-pagination')[0];

        if ($lotsPaginate === null && $lotsTable !== null) {
            $lots = $lotsTable->find('.row.bt-4');
        }

        /** @var \PHPHtmlParser\Dom\Node\HtmlNode $item */
        foreach ($lots as $item) {

            $numberBlock = $item->find('a')[0];

            if ($numberBlock === null) {
                continue;
            }

            $lot = $this->parserPlanningPurchaseNotificationPageService->parseNotification(self::HOST . trim($numberBlock->getAttribute('href')));
            $lot->ikz = trim($numberBlock->innerHtml);

            $notifications->items [] = $lot;
        }


        return $notifications;
    }
}
