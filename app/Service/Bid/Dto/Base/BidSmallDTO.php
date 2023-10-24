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
     * @return \App\Service\Bid\DTO\Base\BidSmallDTO
     */
    public function transform($args)
    {
        $this->contractType = $args['contractType'];
        $this->bidType = $args['bidType'] ?? null;
    }
}
