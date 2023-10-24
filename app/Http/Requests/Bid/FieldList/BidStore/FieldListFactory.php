<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use App\Enums\ContractTypeEnum;
use App\Http\Requests\Bid\BidStoreRequest;

class FieldListFactory
{
    /**
     * @param \App\Http\Requests\Bid\BidStoreRequest $request
     *
     * @return \App\Http\Requests\Bid\FieldList\BidStore\AbstractList
     */
    public static function getInstance(BidStoreRequest $request): AbstractList
    {
        $contract = ContractTypeEnum::from($request->contractType);
        
        if ($contract->equals(ContractTypeEnum::CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL())) {
            return new CreditForFundsRefillList($request);
        }
    
        if ($contract->equals(ContractTypeEnum::CONTRACT_TYPE_LEASING())) {
            return new LeasingList($request);
        }
        
        if ($contract->equals(ContractTypeEnum::CONTRACT_TYPE_KG())) {
            return new KgList($request);
        }
        
        if ($contract->equals(ContractTypeEnum::CONTRACT_TYPE_CORPORATE_CREDIT())) {
            return new CorporateCreditList($request);
        }
        
        if ($contract->equals(ContractTypeEnum::CONTRACT_TYPE_FACTORING())) {
            return new FactoringList($request);
        }
        
        return new DefaultList($request);
    }
}
