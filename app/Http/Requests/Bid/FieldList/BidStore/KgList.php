<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use Illuminate\Support\Collection;

class KgList extends AbstractList
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function get(): Collection
    {
        $list = collect(
            [
                'contractType',
                'entity.inn',
                'bgType',
                'avans',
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
                    'customer.execSum',
                    'dateOutput',
                    'dateFinish'
                ]
            );
        }
        
        return $list;
    }
}
