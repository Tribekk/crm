<?php

namespace App\Service\Bid\DTO\Base;

/**
 *
 */
class BidSmallDTO
{
    public int $contractType;

    public ?int $bidType = null;

    /**
     * @param mixed $args
     *
     * @return BidSmallDTO
     */
    public function transform($args): static
    {
        $this->contractType = $args['contractType'];
        $this->bidType = $args['bidType'] ?? null;
        return $this;
    }
}
