<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use Illuminate\Support\Collection;

class DefaultList extends AbstractList
{
    /**
     * @return \Illuminate\Support\Collection<string>
     */
    public function get(): Collection
    {
        $list = collect(
            [
                'contractType',
                'entity.inn',
                'avans',
                'bgType',
                'biddingLaw',
                'purchase',
                'lots',
                'object',
            ]
        );
        
        if (!empty($this->request->customers)) {
            $list = $list->concat(
                [
                    'customers.*.inn',
                    'customers.*.execSum',
                    'customers.*.dateOutput',
                    'customers.*.dateFinish',
                ]
            );
        } else {
            $list = $list->concat(
                [
                    'customer.inn',
                    'customer.startPrice',
                    'customer.execSum',
                    'dateOutput',
                    'dateFinish'
                ]
            );
        }
        
        return $list;
    }
}
