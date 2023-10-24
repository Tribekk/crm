<?php

namespace App\Models\JSONStructures\Shareholder;

use App\Models\JSONStructures\AbstractStructure;

/**
 * @property float|null $sum                   Сумма в рублях
 * @property float|null $percentagePlain       Размер доли в процентах
 * @property float|null $percentageNominator   Размер доли в виде простой дроби
 * @property float|null $percentageDenominator Размер доли в виде простой дроби
 */
class Share extends AbstractStructure
{
    /**
     * @param null|object|array $data
     */
    public function __construct(object|array|null $data)
    {
        if ($data instanceof Share) {
            $data = $data->toArray();
        } else {
            $data = (array)$data;
        }
        if (!empty($data['percentagePlain'])) {
            $data['percentagePlain'] = (float)$data['percentagePlain'];
        }
        parent::__construct($data);
    }
    
}
