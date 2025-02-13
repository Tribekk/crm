<?php

declare(strict_types=1);

namespace App\Source\Purchase;

use App\Source\Purchase\Dto\BeneficiaryDto;
use App\Source\Purchase\Dto\PurchaseDto;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use PHPHtmlParser\Dom;
use PHPHtmlParser\Dom\Node\HtmlNode;
use PHPHtmlParser\Exceptions\ChildNotFoundException;
use PHPHtmlParser\Exceptions\CircularException;
use PHPHtmlParser\Exceptions\ContentLengthException;
use PHPHtmlParser\Exceptions\LogicalException;
use PHPHtmlParser\Exceptions\NotLoadedException;
use PHPHtmlParser\Exceptions\StrictException;

/**
 * Class PurchaseSource
 *
 * @package App\Source\Purchase
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class PurchaseSource
{
    private const HOST = 'zakupki.gov.ru';
    private const ACCEPT = 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7';

    private Client $client;
    private array $headers;

    private Dom $dom;

    private PurchaseDto $purchase;

    public function __construct(private readonly string $link)
    {
        $this->client = new Client();
        $this->headers = [
            'User-Agent' => HttpHelper::getUserAgent(),
            'Host' => self::HOST,
            'Accept' => self::ACCEPT,
            'Referer' => $link,
            'Sec-Ch-Ua' => '"Not.A/Brand";v="8", "Chromium";v="114", "YaBrowser";v="23"',
            'Sec-Ch-Ua-Platform' => '"macOS"',
            'Cookie' => '_gb_id=6231452183600183468; fbb_s=1; fbb_u=1692475431; sessid=16a00b023be3da1da2753a0dfc0317ba'
        ];
        $this->dom = new Dom;
        $this->purchase = new PurchaseDto();
    }

    /**
     * @return PurchaseDto|null
     * @throws GuzzleException
     */
    public function getPurchase(): PurchaseDto|null
    {
        try {
            $response = $this->client->get($this->link, ['headers' => $this->headers])
                ->getBody()
                ->getContents();
        } catch (\Exception $exception) {
            Log::error('При поиске закупки произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
            return null;
        }

        try {
            $this->dom->loadStr($response);
        } catch (ChildNotFoundException|CircularException|ContentLengthException|LogicalException|StrictException $exception) {
            Log::error('При парсинге закупки произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
            return null;
        }

        return $this->parse();
    }

    private function parse(): PurchaseDto|null
    {
        $this->purchase->link = $this->link;

        $parts = parse_url($this->link);
        $this->purchase->number = (explode('=', $parts['query']))[1] ?? null;

        if (empty($this->purchase->number)) {
            return null;
        }

        $this->getPrice();
        $this->getSubject();
        // $this->getBeneficiary();

        return $this->purchase;
    }

    /**
     * Начальная цена закупки
     *
     * @return void
     */
    private function getPrice(): void
    {
        try {
            $cost = $this->dom->find('.cardMainInfo__content.cost')[0];
            if (empty($cost)) {
                return;
            }
        } catch (ChildNotFoundException|NotLoadedException $exception) {
            Log::error('При поиске НМЦК закупки произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
            return;
        }

        preg_match('/([\d\s,.]+)/', $cost->innerHtml, $match);
        $value = $match[1] ?? null;
        $value = str_replace(' ', '', $value);
        $value = str_replace(',', '.', $value);
        $this->purchase->price = (float)$value;
    }

    /**
     * Предмет закупки
     *
     * @return void
     */
    private function getSubject(): void
    {
        try {
            $item = $this->dom->find('.sectionMainInfo__body .cardMainInfo__section')[0] ?? null;
        } catch (ChildNotFoundException|NotLoadedException $exception) {
            Log::error('При поиска объекта закупки произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
        }
        if (empty($item)) {
            return;
        }
        $item = $item->find('.cardMainInfo__content')[0] ?? null;
        $this->purchase->subject = $item->innerHtml ?? null;
    }

    /**
     * Заказчик
     *
     * @return void
     */
    private function getBeneficiary(): void
    {
        try {
            $item = $this->dom->find('.sectionMainInfo__body .cardMainInfo__section')[1] ?? null;
        } catch (ChildNotFoundException|NotLoadedException $exception) {
            Log::error('При поиска заказчика закупки произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
        }
        if (empty($item)) {
            return;
        }
        $item = $item->find('.cardMainInfo__content a')[0] ?? null;
        if (empty($item)) {
            return;
        }

        $beneficiaryLink = $item->getAttribute('href') ?? null;
        if (empty($beneficiaryLink)) {
            return;
        }

        try {
            $response = $this->client->get($beneficiaryLink, ['headers' => $this->headers])
                ->getBody()
                ->getContents();
        } catch (\Exception $exception) {
            Log::error('При поиске заказчика произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
            return;
        }

        $dom = new Dom();
        try {
            $dom->loadStr($response);
        } catch (ChildNotFoundException|CircularException|ContentLengthException|LogicalException|StrictException $exception) {
            Log::error('При парсинге заказчика произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
            return;
        }

        $beneficiary = new BeneficiaryDto();

        // Наименование
        try {
            $item = $dom->find('.registry-entry__header-mid__number a')[0] ?? null;
        } catch (ChildNotFoundException|NotLoadedException $exception) {
            Log::error('При поиска наименования заказчика произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
        }
        $beneficiary->fullName = empty($item->innerHtml ?? null) ? null : trim($item->innerHtml);

        // Адрес
        try {
            $item = $dom->find('.registry-entry__body-block')[0] ?? null;
            if (!empty($item)) {
                $item = $item->find('.registry-entry__body-value')[0] ?? null;
            }
        } catch (ChildNotFoundException|NotLoadedException $exception) {
            Log::error('При поиска адреса заказчика произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
        }
        $beneficiary->address = empty($item->innerHtml ?? null) ? null : trim($item->innerHtml);

        // ИНН, КПП, ОГРН
        try {
            $item = $dom->find('.registry-entry__body-block')[1] ?? null;
            if (!empty($item)) {
                $items = $item->find('.col-md-auto') ?? [];
            }
        } catch (ChildNotFoundException|NotLoadedException $exception) {
            Log::error('При поиска адреса заказчика произошла ошибка: ' . $exception->getMessage() . PHP_EOL, [
                'link' => $this->link,
                'exception' => $exception
            ]);
        }
        if (empty($items)) {
            return;
        }
        foreach ($items as $item) {
            $field = $item->find('.registry-entry__body-title')[0] ?? null;
            if (empty($field)) {
                continue;
            }
            $field = $field->innerHtml;
            if ($field === 'ОГРН') {
                $value = ($item->find('.registry-entry__body-value')[0] ?? null);
                $beneficiary->ogrn = empty($value->innerHtml ?? null) ? null : trim($value->innerHtml);
            }
            if ($field === 'ИНН') {
                $value = ($item->find('.registry-entry__body-value')[0] ?? null);
                $beneficiary->inn = empty($value->innerHtml ?? null) ? null : trim($value->innerHtml);
            }
            if ($field === 'КПП') {
                $value = ($item->find('.registry-entry__body-value')[0] ?? null);
                $beneficiary->kpp = empty($value->innerHtml ?? null) ? null : trim($value->innerHtml);
            }
        }
        $beneficiary->address = empty($item->innerHtml ?? null) ? null : trim($item->innerHtml);

        $this->purchase->beneficiary = $beneficiary;
    }
}
