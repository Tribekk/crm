<?php

namespace App\Service\Bid;

use App\Models\Bid;
use App\Enums\BidTagsEnum;
use App\Enums\BidStatusEnum;
use App\Service\Entity\EntityService;

class TagService
{
    /**
     * Применим ли указанный тэг к заявке
     *
     * @param \App\Models\Bid        $bid
     * @param \App\Enums\BidTagsEnum $tag
     *
     * @return bool
     */
    public function bidFitsForTag(Bid $bid, BidTagsEnum $tag): bool
    {
        if ($tag->equals(BidTagsEnum::DECLINED_OVER_10_MILLION())) {
            return $this->bidFitsDeclined10MlnTag($bid);
        }
        
        if ($tag->equals(BidTagsEnum::INSURANCE_REQUIRED())) {
            return $this->bidFitsInsuranceRequiredTag($bid);
        }
        
        return false;
    }
    
    /**
     * @param \App\Models\Bid $bid
     *
     * @return bool
     */
    public function bidFitsDeclined10MlnTag(Bid $bid): bool
    {
        return $bid->status === BidStatusEnum::BANK_DECLINED
            && $bid->exec_sum >= 10_000_000;
    }
    
    /**
     * @param \App\Models\Bid $bid
     *
     * @return bool
     */
    public function bidFitsInsuranceRequiredTag(Bid $bid): bool
    {
        return (new EntityService())->shouldHaveInsurance($bid->principal);
    }
    
}
