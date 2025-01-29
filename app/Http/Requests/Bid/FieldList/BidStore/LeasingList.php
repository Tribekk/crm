<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use Illuminate\Support\Collection;

class LeasingList extends AbstractList
{
    /**
     * @return Collection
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
