<?php

namespace App\Service\Bid\Documents\Catalog;

use App\Service\Documents\DocumentAbstract;
use App\Service\Documents\Bids\AbstractBidDocument;

/**
 * Class BaseBidDocument
 *
 * @package App\Service\Documents\Agents\Catalog\AgentScore
 */
class BaseBidDocument extends AbstractBidDocument
{
    /**
     * Сгенерировать
     *
     * @return \App\Service\Documents\DocumentAbstract
     *
     */
    public function generate(): DocumentAbstract
    {
        return $this;
    }
}
