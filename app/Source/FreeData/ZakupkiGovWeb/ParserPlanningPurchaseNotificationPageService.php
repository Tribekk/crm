<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;

use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ParserPlanningPurchaseNotificationsPageService
 *
 * Парсер страницы планируемой ЗАКУПКИ
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ParserPlanningPurchaseNotificationPageService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
    ) {
    }

    public function parseNotification($link)
    {
        $domPurchase = $this->zakupkiHttpClient->getDom($link);

        $lot = new \stdClass();
        $lot->link = $link;

        $listInfo = $domPurchase->find('div.cardMainInfo__section');

        foreach ($listInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.cardMainInfo__title')[0];
            if ($titleBlock === null){
                continue;
            }
            $title = $titleBlock->innerHtml;

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.cardMainInfo__content')[0];
            $value = trim($valueBlock->innerHtml);

            if ($title === 'Объект закупки') {
                $lot->nameObjectPurchase = $value;
            }

            if ($title === 'Размещено') {
                $lot->datePublish = Carbon::parse($value)->format('Y-m-d');
            }
            if ($title === 'Обновлено') {
                $lot->dateUpdate = Carbon::parse($value)->format('Y-m-d');
            }
        }
        $headerInfo = $domPurchase->find('div.sectionMainInfo__header')[0]->find('span');

        if (str_contains($headerInfo[0]->innerhtml, '44-ФЗ')) {
            $lot->fz = 44;
        }
        if (str_contains($headerInfo[0]->innerhtml, '223-ФЗ')) {
            $lot->fz = 223;
        }
        $lot->status = $headerInfo[1]->innerhtml;

        $listInfo = $domPurchase->find('section.blockInfo__section');

        foreach ($listInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.section__title')[0];
            if ($titleBlock === null){
                continue;
            }
            $title = $titleBlock->innerHtml;

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.section__info')[0];
            $value = trim($valueBlock->innerHtml);

            if ($title === 'Объем финансового обеспечения') {
                preg_match('/([\d\s,.]+)/', $value, $match);
                $value = $match[1] ?? null;
                $value = str_replace(array(' ', ','), array('', '.'), $value);
                $lot->price = (float)$value;
            }
            if ($title === 'Уникальный номер позиции плана-графика') {
                $lot->positionNumber = $value;
            }
            if ($title === 'Планируемый год размещения извещения (извещений) об осуществлении закупки или приглашения (приглашений) принять участие в определении поставщика (подрядчика, исполнителя) либо заключения контракта (контрактов) с единственным поставщиком (подрядчиком, исполнителем)') {
                $lot->planningYear = $value;
            }
            if ($title === 'Наименование объекта закупки') {
                $lot->nameObjectPurchase = $value;
            }

        }


        $ikzBlock = $domPurchase->find('.ikzInputs')[0];
        if ($ikzBlock !== null) {
            $listInfo = $ikzBlock->find('div');

            foreach ($listInfo as $item) {

                /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                $titleBlock = $item->find('.ikzInputs__label')[0];
                $title = $titleBlock->innerHtml;

                /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                $valueBlock = $item->find('.ikzInputs__input')[0];
                $value = $valueBlock->getAttribute('value');

                if ($title === 'Идентификационный код заказчика') {
                    $lot->customerIkz = $value;
                }
                if ($title === 'Номер в плане-графике') {
                    $lot->planNumber = $value;
                }
                if ($title === 'Код ОКПД2') {
                    $lot->okpd2 = $value;
                }
                if ($title === 'Код вида расходов') {
                    $lot->expenseTypeCode = $value;
                }

            }
        } else {
            dump('ikzInputs in not found!! - ' . $link);
        }

        $blocks = $domPurchase->find('.row.blockInfo');

        $lot->objects = [];
        foreach ($blocks as $block) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $block->find('.blockInfo__title')[0];
            if ($titleBlock === null) {
                continue;
            }
            $title = $titleBlock->innerHtml;

            if ($title === 'Информация об объекте закупки') {
                $titles = $block->find('thead')[0]->find('tr.tableBlock__row')[0]->find('th');
                $keys = [];
                foreach ($titles as $key => $title) {
                    if ($title->innerhtml === 'Код товара, работы, услуги') {
                        $keys[$key] = 'okpd2';
                    }
                    if ($title->innerhtml === 'Наименование товара, работы, услуги') {
                        $keys[$key] = 'description';
                    }
                }

                $values = $block->find('tbody')[0]->find('tr.tableBlock__row');
                foreach ($values as $row) {
                    $columns = $row->find('td');
                    $object = new \stdClass();
                    foreach ($keys as $i => $key) {
                        $object->{$key} = trim($columns[$i]->innerhtml);
                    }
                    $lot->objects[] = $object;
                }

            }
        }

        return $lot;
    }
}
