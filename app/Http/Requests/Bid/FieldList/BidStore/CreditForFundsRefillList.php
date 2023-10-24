<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use Illuminate\Support\Collection;

class CreditForFundsRefillList extends AbstractList
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function get(): Collection
    {
        $list = collect(
            [
                'execSum',
                'contractType',
                'entity.inn',
                'dateOutput',
                'dateFinish',
            ]
        );
        
        return $list;
    }
}
