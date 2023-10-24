<?php

namespace App\Http\Requests\Bid\FieldList\BidStore;

use Illuminate\Support\Collection;

class FactoringList extends AbstractList
{
    /**
     * @return Collection
     */
    public function get(): Collection
    {
        return collect(
            [
                'contractType',
                'bgType',
                'execSum',
                'entity.inn',
                'customer.inn',
                'dateOutput',
            ]
        );
    }
}
