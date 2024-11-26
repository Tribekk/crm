<?php

declare(strict_types=1);

namespace App\Crm\Modules\Bid\Dto;

use App\Enums\AddressTypeEnum;

/**
 * Class CreateBidDto
 *
 * @package App\Source\YoFin\Dto
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final class DealBidDto
{
    /** @var string  */
    public string $crm_deal_id;
    /** @var int  */
    public int $bid_id;
    /** @var string  */
    public string $link;
    /** @var string  */
    public string $inn;
    /** @var string  */
    public string $ogrn;
    /** @var float  */
    public float $sum;
    /** @var string  */
    public string $dateFinish;
    /** @var string|null  */
    public string|null $purchase;
    /** @var int  */
    public int $product;
    /** @var int  */
    public int $type;
    /** @var object  */
    public object $response;

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
