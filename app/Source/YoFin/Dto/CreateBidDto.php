<?php

declare(strict_types=1);

namespace App\Source\YoFin\Dto;

use App\Enums\AddressTypeEnum;

/**
 * Class CreateBidDto
 *
 * @package App\Source\YoFin\Dto
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final class CreateBidDto
{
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
    /** @var string  */
    public string $source;

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
