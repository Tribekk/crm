<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use App\Enums\BidTypeEnum;
use Illuminate\Support\Collection;

class CorporateCreditList extends AbstractList
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function get(): Collection
    {
        $bidType = BidTypeEnum::from($this->request->bgType);
        
        if ($bidType->equals(BidTypeEnum::CREDIT_FOR_CONTRACT())) {
            return (new DefaultList($this->request))->get();
        }
        
        return (new CreditForFundsRefillList($this->request))->get();
    }
}
