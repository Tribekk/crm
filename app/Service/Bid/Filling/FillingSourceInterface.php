<?php

namespace App\Service\Bid\Filling;

use App\Service\Bid\DTO\FullBidDto;

interface FillingSourceInterface
{
    /**
     * @return null|FullBidDto
     */
    public function get(): ?FullBidDto;
}
