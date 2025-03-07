<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Bid\Dto;

/**
 * Class DealBidStatusDto
 *
 * @package App\Source\YoFin\Dto
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final class DealBidStatusDto
{
    /** @var string */
    public string $crm_bid_id;
    /** @var int */
    public int $bid_id;
    /** @var string */
    public string $bank_slug;
    /** @var int */
    public int $status;

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
