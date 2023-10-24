<?php

declare(strict_types=1);


namespace App\Source\FreeData\ZakupkiGovWeb;

use Carbon\Carbon;
use GuzzleHttp\Client;
use PHPHtmlParser\Dom;

/**
 * Class ParserNotificationPageService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ParserNotificationPageService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
    ) {
    }


    public function parsePage($link)
    {
        $domPurchase = $this->zakupkiHttpClient->getDom($link);

        if ($domPurchase === null) {
            return null;
        }

        $notification = new \stdClass();
        $notification->link = $link;

        $parts = parse_url($link);
        parse_str($parts['query'], $query);

        $notification->number = $query['regNumber'];

        $titleDom = $domPurchase->find('title')[0];

        if (trim($titleDom->innerhtml) === 'Превышен лимит времени ожидания.') {
            dump('EMPTY PAGE');
            return null;
        }

        $headerInfo = $domPurchase->find('div.sectionMainInfo__header')[0]->find('.cardMainInfo__title')[0];
        $ar = explode('<', $headerInfo->innerhtml);
        $strFz = trim($ar[0]);
        if (str_contains($strFz, '44-ФЗ')) {
            $notification->fz = 44;
        }
        if (str_contains($strFz, '223-ФЗ')) {
            $notification->fz = 223;
        }
        $statusStr = $domPurchase->find('span.cardMainInfo__state')[0]->innerhtml;
        $notification->status = trim($statusStr);


        $cost = $domPurchase->find('.cardMainInfo__content.cost')[0];
        if ($cost !== null) {

            preg_match('/([\d\s,.]+)/', $cost->innerHtml, $match);
            $value = $match[1] ?? null;
            $value = str_replace(' ', '', $value);
            $value = str_replace(',', '.', $value);
            $notification->price = (float)$value;
        }

        $links = $domPurchase->find('.rel-links')[0]->find('a');
        foreach ($links as $link) {
            $titleLink = $link->innerhtml;
            $valueLink = self::HOST . $link->getAttribute('href');
            if ($titleLink === 'Контракт') {
                $notification->contractLink = $valueLink;
            }
            if ($titleLink === 'Позиция плана-графика') {
                $notification->planLink = $valueLink;
            }
        }

        $blocks = $domPurchase->find('.row.blockInfo');
        $notification->objects = [];
        foreach ($blocks as $block) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $block->find('.blockInfo__title')[0];
            if ($titleBlock === null) {
                continue;
            }
            $title = $titleBlock->innerHtml;
            if ($title === 'Общая информация о закупке') {
                $listInfo = $block->find('section.blockInfo__section');

                foreach ($listInfo as $item) {

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $titleBlock = $item->find('.section__title')[0];
                    if ($titleBlock === null) {
                        continue;
                    }
                    $title = $titleBlock->innerHtml;

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $valueBlock = $item->find('.section__info')[0];
                    $value = trim($valueBlock->innerHtml);

                    if ($title === 'Способ определения поставщика (подрядчика, исполнителя)') {
                        $notification->methodDeterminingSupplier = $value;
                    }
                    if ($title === 'Сведения о связи с позицией плана-графика') {
                        $notification->plannningNumber = $valueBlock->find('a')[0]->innerhtml;
                    }
                    if ($title === 'Адрес электронной площадки в информационно-телекоммуникационной сети «Интернет»') {
                        $notification->siteAddress = $valueBlock->find('a')[0]->innerhtml;
                    }
                    if ($title === 'Наименование объекта закупки') {
                        $notification->nameObjectPurchase = $value;
                    }

                }

            }

            if ($title === 'Информация о процедуре закупки' || $title === 'Информация о процедуре электронного аукциона') {
                $listInfo = $block->find('section.blockInfo__section');

                foreach ($listInfo as $item) {

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $titleBlock = $item->find('.section__title')[0];
                    if ($titleBlock === null) {
                        continue;
                    }
                    $title = $titleBlock->innerHtml;

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $valueBlock = $item->find('.section__info')[0];
                    $value = trim($valueBlock->innerHtml);

                    if ($title === 'Дата и время начала срока подачи заявок') {
                        preg_match('/^(\d\d\.\d\d\.\d\d\d\d \d\d:\d\d)/', trim($value), $match);

                        $value = $match[1] ?? null;
                        $notification->datetime_start_bid_supply = Carbon::parse($value)->format('Y-m-d');
                    }
                    if ($title === 'Дата и время окончания срока подачи заявок') {
                        preg_match('/^(\d\d\.\d\d\.\d\d\d\d \d\d:\d\d)/', trim($value), $match);
                        $value = $match[1] ?? null;
                        $notification->datetime_end_bid_supply = Carbon::parse($value)->format('Y-m-d');
                    }
                    if ($title === 'Дата и время окончания срока подачи заявок на участие в электронном аукционе') {
                        preg_match('/^(\d\d\.\d\d\.\d\d\d\d \d\d:\d\d)/', trim($value), $match);
                        $value = $match[1] ?? null;
                        $notification->datetime_end_bid_supply = Carbon::parse($value)->format('Y-m-d');
                    }
                    if ($title === 'Дата подведения итогов определения поставщика (подрядчика, исполнителя)') {
                        $notification->date_summing_up = Carbon::parse($value)->format('Y-m-d');
                    }
                    if ($title === 'Дата проведения аукциона в электронной форме') {
                        $notification->date_auction = Carbon::parse($value)->format('Y-m-d');
                    }
                    if ($title === 'Время проведения аукциона') {
                        $notification->time_auction = $value;
                    }

                }

            }

            if ($title === 'Начальная (максимальная) цена контракта') {
                $listInfo = $block->find('section.blockInfo__section');

                foreach ($listInfo as $item) {

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $titleBlock = $item->find('.section__title')[0];
                    if ($titleBlock === null) {
                        continue;
                    }
                    $title = $titleBlock->innerHtml;

                    /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                    $valueBlock = $item->find('.section__info')[0];
                    $value = trim($valueBlock->innerHtml);

                    if ($title === 'Начальная (максимальная) цена контракта') {
                        $notification->start_price = $value;
                    }
                    if ($title === 'Идентификационный код закупки (ИКЗ)') {
                        $notification->ikz = $value;
                    }

                }

            }

            if ($title === 'Информация об объекте закупки') {
                $titles = $block->find('thead')[0]->find('tr.tableBlock__row')[0]->find('th');
                $keys = [];
                foreach ($titles as $i => $title) {
                    $key = $i +1;
                    if (trim($title->innerhtml) === 'Наименование товара, работы, услуги по ОКПД2, КТРУ') {
                        $keys[$key] = 'description';
                    }
                    if (trim($title->innerhtml) === 'Код позиции') {
                        $keys[$key] = 'okpd2';
                    }

                    if (trim($title->innerhtml) === 'Ед. измерения') {
                        $keys[$key] = 'okei';
                    }
                    if (trim($title->innerhtml) === 'Количество (объем работы, услуги)') {
                        $keys[$key] = 'quantity';
                    }
                    if (trim($title->innerhtml) === 'Цена за ед., ₽' || trim($title->innerhtml) === 'Цена за ед., &#8381;') {
                        $keys[$key] = 'unit_price';
                    }
                    if (trim($title->innerhtml) === 'Стоимость, ₽' || trim($title->innerhtml) === 'Стоимость, &#8381;') {
                        $keys[$key] = 'total_price';
                    }
                }
                $values = $block->find('tbody')[0]->find('tr.tableBlock__row');
                foreach ($values as $row) {
                    $columns = $row->find('td');
                    if (count($columns)-1 !== count($titles)) {
                        continue;
                    }
                    $object = new \stdClass();

                    foreach ($keys as $index => $key) {

                        if ($key === 'okpd2') {
                            $object->okpd2 = $value;
                            continue;
                        }
                        if ($key === 'unit_price') {
                            $value = str_replace([' ', ','], ['', '.'], $columns[$index]->innerhtml);
                            $object->unit_price = (float)$value;
                            continue;
                        }
                        if ($key === 'quantity') {
                            $str = '';
                            $pBlock = $columns[$index]->find('p')[0];
                            if ($pBlock !== null) {
                                $object->{$key} = html_entity_decode(trim($pBlock->getAttribute('data-tooltip')));
                                if (!empty($object->{$key})) {
                                    continue;
                                }
                            }
                            $values = $columns[$index]->find('div');
                            if (count($values) === 0) {
                                $object->{$key} = html_entity_decode(trim($columns[$index]->innerhtml));
                            } else {
                                foreach ($values as $value) {
                                    $ar = explode('<div class="help-icon', html_entity_decode(trim($value->innerhtml)));
                                    $str .= $ar[0];
                                }
                                $object->{$key} = html_entity_decode(trim($str));
                            }
                            continue;
                        }
                        if ($key === 'total_price') {
                            $value = preg_replace('/[^0-9\,\.]+/', '', $columns[$index]->innerhtml);
                            $value = str_replace([' ', ','], ['', '.'], $value);
                            $object->total_price = (float)$value;
                            continue;
                        }
                        if ($key === 'description') {
                            $str = '';
                            $values = $columns[$index]->find('div');
                            if (count($values) === 0) {
                                $object->{$key} = html_entity_decode(trim($columns[$index]->innerhtml));
                            } else {
                                foreach ($values as $value) {
                                    $str .= html_entity_decode(trim($value->innerhtml));
                                }
                                $object->{$key} = html_entity_decode(trim($str));
                            }
                            continue;
                        }
                        $object->{$key} = html_entity_decode(trim($columns[$index]->innerhtml));
                    }
                    $notification->objects[] = $object;
                }

            }
        }


        return $notification;
    }

}
