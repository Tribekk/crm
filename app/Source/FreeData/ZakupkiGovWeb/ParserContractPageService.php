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
class ParserContractPageService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
    ) {
    }


    public function parseContractPage($link)
    {
        $domPurchase = $this->zakupkiHttpClient->getDom($link);

        $contract = new \stdClass();
        $contract->link = $link;

        $parts = parse_url($link);
        parse_str($parts['query'], $query);

        $contract->number = $query['reestrNumber'];

        $titleDom = $domPurchase->find('title')[0];

        if (trim($titleDom->innerhtml) === 'Превышен лимит времени ожидания.') {
            dump('EMPTY PAGE');
            return null;
        }


        $cost = $domPurchase->find('.cardMainInfo__content.cost')[0];
        if ($cost !== null) {

            preg_match('/([\d\s,.]+)/', $cost->innerHtml, $match);
            $value = $match[1] ?? null;
            $value = str_replace(' ', '', $value);
            $value = str_replace(',', '.', $value);
            $contract->price = (float)$value;
        }

        $links = $domPurchase->find('.href-block')[0]->find('.href');
        foreach ($links as $link) {
            $link = $link->find('a')[0];
            $titleLink = $link->innerhtml;
            $valueLink = self::HOST . $link->getAttribute('href');
            if ($titleLink === 'Закупка'){
                $contract->purchaseLink = $valueLink;
            }
            if ($titleLink === 'Заказчик'){
                $contract->customerLink = $valueLink;
            }
            if ($titleLink === 'Позиция плана-графика'){
                $contract->planLink = $valueLink;
            }
        }
        $listInfo = $domPurchase->find('.blockInfo__section.section');
        foreach ($listInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.section__title')[0];
            if ($titleBlock === null) {
                continue;
            }

            $title = trim($titleBlock->innerHtml);

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.section__info')[0];
            $value = html_entity_decode(trim($valueBlock->innerHtml));

            if ($title === 'Реестровый номер контракта') {
                $value = str_replace(' ', '', $value);
                $contract->number = $value;
            }

            if ($title === 'Идентификационный код закупки (ИКЗ)') {
                $contract->ikz = $value;
            }

            if ($title === 'Способ определения поставщика (подрядчика, исполнителя)') {
                $contract->methodDeterminingSupplier = $value;
            }
            if ($title === 'Дата размещения (по местному времени)') {
                preg_match('/^(\d\d\.\d\d\.\d\d\d\d \d\d:\d\d)/', trim($value), $match);
                $value = $match[1] ?? null;
                $contract->datePublish = Carbon::parse($value)->format('Y-m-d');
            }

            if ($title === 'Дата заключения контракта') {
                preg_match('/^(\d\d\.\d\d\.\d\d\d\d)/', trim($value), $match);
                $value = $match[1] ?? null;
                $contract->dateConclusionContract = Carbon::parse($value)->format('Y-m-d');
            }
            if ($title === 'Дата начала исполнения контракта') {
                preg_match('/^(\d\d\.\d\d\.\d\d\d\d)/', trim($value), $match);
                $value = $match[1] ?? null;
                $contract->dateStartContractExecution = Carbon::parse($value)->format('Y-m-d');
            }
            if ($title === 'Дата окончания исполнения контракта') {
                preg_match('/^(\d\d\.\d\d\.\d\d\d\d)/', trim($value), $match);
                $value = $match[1] ?? null;
                $contract->dateEndContractExecution = Carbon::parse($value)->format('Y-m-d');;
            }
            if ($title === 'Место поставки товара, выполнения работы или оказания услуги') {
                $contract->placeServiceProvision = $value;
            }

            if ($title === 'Основание заключения контракта с единственным поставщиком') {
                $contract->basisConclusionContract = $value;
            }

            if ($title === 'Размер аванса') {
                $contract->avans = $value;
            }

            if ($title === 'Статус контракта') {
                $contract->status = $value;
            }
            if ($title === 'Предмет контракта') {
                $contract->contractSubject = $value;
            }
        }

        $blocks = $domPurchase->find('.row.blockInfo');

        $contract->suppliers = [];
        foreach ($blocks as $block) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $block->find('.blockInfo__title')[0];
            if ($titleBlock === null) {
                continue;
            }
            $title = $titleBlock->innerHtml;

            if ($title === 'Информация о поставщиках') {
                $titles = $block->find('thead')[0]->find('tr.tableBlock__row')[0]->find('th');
                $keys = [];
                foreach ($titles as $key => $title) {

                    if (trim($title->innerhtml) === 'Организация') {
                        $keys[$key] = 'entity';
                    }
                    if (trim($title->innerhtml) === 'Страна, код') {
                        $keys[$key] = 'country';
                    }
                    if (trim($title->innerhtml) === 'Адрес места нахождения') {
                        $keys[$key] = 'address';
                    }
                    if (trim($title->innerhtml) === 'Почтовый адрес') {
                        $keys[$key] = 'postAddress';
                    }
                    if (trim($title->innerhtml) === 'Телефон, электронная почта') {
                        $keys[$key] = 'contacts';
                    }
                    if (trim($title->innerhtml) === 'Статус') {
                        $keys[$key] = 'status';
                    }
                }

                $values = $block->find('tbody')[0]->find('tr.tableBlock__row');
                foreach ($values as $row) {
                    $supplier = new \stdClass();
                    $columns = $row->find('td');

                    foreach ($keys as $i => $key) {
                        if ($key === 'contacts') {
                            $contacts = explode('<br />', trim($columns[$i]->innerHtml));
                            $supplier->email = isset($contacts[1]) ? $contacts[1] : null;
                            $supplier->phone = isset($contacts[0]) ? preg_replace('/[^0-9]+/', '', $contacts[0]) : null;
                            continue;
                        }
                        if ($key === 'country') {
                            $supplier->country = explode('<br />', trim($columns[$i]->innerHtml));
                            continue;
                        }
                        if ($key === 'entity') {
                            $ar = explode('<section', html_entity_decode(trim($columns->innerhtml)));

                            $titleSupplier = $ar[0];
                            $supplierColumn = $columns->find('section');
                            foreach ($supplierColumn as $item) {
                                $infoRow = $item->find('span');
                                /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                                $titleBlock = $infoRow[0];

                                if ($titleBlock === null) {
                                    continue;
                                }

                                $title = $titleBlock->innerHtml;

                                /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
                                $value = trim($infoRow[1]->innerHtml);

                                if ($title === 'ИНН:') {
                                    $supplier->inn = $value;
                                }

                                if ($title === 'КПП:') {
                                    $supplier->kpp = $value;
                                }
                            }

                            if (strlen($supplier->inn) === 12) {
                                $titleSupplier = explode('<br />', $titleSupplier);
                                $titleSupplier = $titleSupplier[0];
                                dump($titleSupplier);
                                $supplier->shortName = 'ИП ' . trim($titleSupplier);
                                $supplier->fullName = 'Индивидуальный предприниматель ' . trim($titleSupplier);
                            } else {
                                dump($titleSupplier);
                                $title = explode('(', trim($titleSupplier));
                                if (isset($title[1])) {
                                    $supplier->shortName = trim(str_replace(')', '', $title[1]));
                                    $supplier->fullName = trim($title[0]);
                                } else {
                                    $supplier->shortName = trim($title[0]);
                                }

                            }
                            continue;
                        }

                        $supplier->{$key} = html_entity_decode(trim($columns[$i]->innerhtml));
                    }
                    $contract->suppliers[] = $supplier;
                }

            }
        }

        $this->parseObject($contract);

        return $contract;
    }

    private function parseObject($contract)
    {

        $objectsLink = str_replace('common-info.html', 'payment-info-and-target-of-order.html', $contract->link);

        $objectsDom = $this->zakupkiHttpClient->getDom($objectsLink);

        $contract->objects = [];

        $blocks = $objectsDom->find('.row.blockInfo');
        foreach ($blocks as $block) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $block->find('.blockInfo__title')[0];
            if ($titleBlock === null) {
                continue;
            }
            $title = $titleBlock->innerHtml;

            if ($title === 'Объекты закупки') {
                $titles = $block->find('thead')[0]->find('tr.tableBlock__row')[0]->find('th');
                $keys = [];
                foreach ($titles as $key => $title) {
                    if ($title->innerhtml === 'Наименование объекта закупки и его характеристики') {
                        $keys[$key] = 'description';
                    }
                    if ($title->innerhtml === 'Позиции по КТРУ, ОКПД2') {
                        $keys[$key] = 'okpd2';
                    }
                    if ($title->innerhtml === 'Тип объекта закупки') {
                        $keys[$key] = 'type';
                    }
                    if ($title->innerhtml === 'Количество товара, объем работы, услуги,<br />Единица измерения') {
                        $keys[$key] = 'quantity';
                    }
                    if ($title->innerhtml === 'Цена за единицу измерения, ₽') {
                        $keys[$key] = 'unit_price';
                    }
                    if ($title->innerhtml === 'Страна происхождения товара') {
                        $keys[$key] = 'country';
                    }
                    if ($title->innerhtml === 'Сумма, ₽') {
                        $keys[$key] = 'total_price';
                    }
                }

                $values = $block->find('tbody')[0]->find('tr.tableBlock__row');
                foreach ($values as $row) {
                    $columns = $row->find('td');
                    if (count($columns) !== count($titles)) {
                        continue;
                    }

                    $object = new \stdClass();

                    foreach ($keys as $i => $key) {
                        if ($key === 'okpd2') {
                            preg_match('/([\d]{2}\.[\d]{2}\.[\d]{2}\.[\d]{3})/', $columns[$i]->innerhtml, $match);
                            $value = $match[1] ?? null;
                            $object->okpd2 = $value;
                            continue;
                        }
                        if ($key === 'unit_price') {
                            $value = str_replace([' ', ','], ['', '.'], $columns[$i]->innerhtml);
                            $object->unit_price = (float)$value;
                            continue;
                        }
                        if ($key === 'quantity') {
                            $str = '';
                            $pBlock = $columns[$i]->find('p')[0];
                            if ($pBlock !== null) {
                                $object->{$key} = html_entity_decode(trim($pBlock->getAttribute('data-tooltip')));
                                if (!empty($object->{$key})) {
                                    continue;
                                }
                            }
                            $values = $columns[$i]->find('div');
                            if (count($values) === 0) {
                                $object->{$key} = html_entity_decode(trim($columns[$i]->innerhtml));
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
                            $value = preg_replace('/[^0-9\,\.]+/', '', $columns[$i]->innerhtml);
                            $value = str_replace([' ', ','], ['', '.'], $value);
                            $object->total_price = (float)$value;
                            continue;
                        }
                        if ($key === 'description') {
                            $str = '';
                            $values = $columns[$i]->find('div');
                            if (count($values) === 0) {
                                $object->{$key} = html_entity_decode(trim($columns[$i]->innerhtml));
                            } else {
                                foreach ($values as $value) {
                                    $str .= html_entity_decode(trim($value->innerhtml));
                                }
                                $object->{$key} = html_entity_decode(trim($str));
                            }
                            continue;
                        }
                        $object->{$key} = html_entity_decode(trim($columns[$i]->innerhtml));
                    }
                    $contract->objects[] = $object;
                }

            }
        }
    }
}
