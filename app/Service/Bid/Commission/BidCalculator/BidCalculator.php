<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission\BidCalculator;

/**
 * Class BidCalculator
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class BidCalculator
{

    /**
     * BasicCalculator constructor.
     */
    public function __construct(

    ) {
    }

    /**
     * @return BidCommissionResultDto
     */
    public function calculateByTariff(BidCalcDto $args): BidCommissionResultDto
    {


        return new BidCommissionResultDto();
    }
}
