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
class ParserRnpCardPageService
{
    private const HOST = 'https://zakupki.gov.ru';

    public function __construct(
        private ZakupkiHttpClient $zakupkiHttpClient,
    ) {
    }


    public function parseByLink($link)
    {
        $domPurchase = $this->zakupkiHttpClient->getDom($link);

        $rnp = new \stdClass();
        $rnp->link = $link;

        $parts = parse_url($link);
        parse_str($parts['query'], $query);

        $rnp->id = $query['id'] ?? $query['supplierInfoId'];

        $titleDom = $domPurchase->find('title')[0];

        if (trim($titleDom->innerhtml) === 'Превышен лимит времени ожидания.') {
            return null;
        }
        $rnp->entity = new \stdClass();


        //
        $listInfo = $domPurchase->find('div.cardMainInfo__section');

        foreach ($listInfo as $item) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $item->find('.cardMainInfo__title')[0];
            $title = trim($titleBlock->innerHtml);

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $valueBlock = $item->find('.cardMainInfo__content')[0];
            $value = trim($valueBlock->innerHtml);

            if ($title === 'Планируемая дата исключения') {
                $rnp->datePlannedExclusion = Carbon::parse($value)->format('Y-m-d');
            }

            if ($title === 'Исключено') {
                $rnp->datePlannedExclusion = Carbon::parse($value)->format('Y-m-d');
            }

            if ($title === 'Обновлено') {
                $rnp->dateUpdate = Carbon::parse($value)->format('Y-m-d');
            }
            if ($title === 'Включено') {
                $rnp->dateInclusion = Carbon::parse($value)->format('Y-m-d');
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
            $value = trim($valueBlock->innerHtml);

            if ($title === 'Наименование/ФИО') {
                $rnp->entity->fullName = html_entity_decode($value);
            }
            if ($title === 'Сокращенное наименование') {
                $rnp->entity->shortName = html_entity_decode($value);
            }
            if ($title === 'ИНН (или аналог ИНН для иностранного лица)') {
                $rnp->entity->inn = $value;
            }
            if ($title === 'КПП') {
                $rnp->entity->kpp = $value;
            }
            if ($title === 'Номер реестровой записи в ЕРУЗ') {
                $rnp->entity->eisNumber = $value;
            }
            if ($title === 'Причина для внесения в РНП 44-ФЗ') {
                $rnp->reason = $value;
            }
            if ($title === 'Причина для внесения в реестр') {
                $rnp->reason = $value;
            }

            if ($title === 'Уполномоченный орган, осуществивший включение сведений в РНП 44-ФЗ') {
                $rnp->complaintName = $value;
            }
            if ($title === 'Реестровый номер') {
                $rnp->number = $value;
            }

            if ($title === 'Дата включения сведений в РНП 44-ФЗ') {
                $rnp->dateInclusion = Carbon::parse($value)->format('Y-m-d');;
            }

            if ($title === 'Статус записи') {
                $rnp->status = $value;
            }

            if ($title === 'Дата исключения') {
                $rnp->dateExclusion = Carbon::parse($value)->format('Y-m-d');;
            }
        }

        $blocks = $domPurchase->find('.row.blockInfo');

        $rnp->entity->peoples = [];
        foreach ($blocks as $block) {

            /** @var \PHPHtmlParser\Dom\Node\HtmlNode $title */
            $titleBlock = $block->find('.blockInfo__title')[0];
            if ($titleBlock === null) {
                continue;
            }
            $title = $titleBlock->innerHtml;

            if ($title === 'Информация об иных лицах, включаемых в реестр') {
                $titles = $block->find('thead')[0]->find('tr.tableBlock__row')[0]->find('th');
                $keys = [];
                foreach ($titles as $key => $title) {

                    if (trim($title->innerhtml) === 'Тип лица') {
                        $keys[$key] = 'type';
                    }
                    if (trim($title->innerhtml) === 'Наименование / ФИО') {
                        $keys[$key] = 'name';
                    }
                    if (trim($title->innerhtml) === 'ИНН (или аналог ИНН для иностранного лица)') {
                        $keys[$key] = 'inn';
                    }
                }

                $values = $block->find('tbody')[0]->find('tr.tableBlock__row');
                foreach ($values as $row) {
                    $columns = $row->find('td');
                    $object = new \stdClass();
                    foreach ($keys as $i => $key) {
                        $object->{$key} = trim($columns[$i]->innerhtml);
                    }
                    $rnp->entity->peoples[] = $object;
                }

            }
        }


        return $rnp;
    }

}
