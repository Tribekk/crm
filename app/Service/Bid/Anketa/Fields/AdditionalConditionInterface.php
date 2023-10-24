<?php

namespace App\Service\Bid\Anketa\Fields;

interface AdditionalConditionInterface
{
    /**
     * @return array
     */
    public function applyConditions(): array;
}
