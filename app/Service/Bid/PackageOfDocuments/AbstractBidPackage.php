<?php

namespace App\Service\Bid\PackageOfDocuments;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;

abstract class AbstractBidPackage  extends AbstractPackage
{
    /**
     * @var AnketaFieldsService
     */
    protected AnketaFieldsService $service;

    /**
     * @param \App\Models\Bids\Bid $bid
     * @param null|array      $bankSlugs
     */
    public function __construct(
        protected Bid        $bid,
        protected array|null $bankSlugs = null,
    ) {
        $this->service = new AnketaFieldsService();
    }

    /**
     * @param array $bankSlugs
     *
     * @return $this
     */
    public function forBanks(array $bankSlugs): self
    {
        $this->bankSlugs = $bankSlugs;
        return $this;
    }
}
