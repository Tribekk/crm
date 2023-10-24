<?php

namespace App\Service\Bid\Commission\Rates\Dto;

/**
 *
 */
class ChooseRateDto
{
    /** @var int */
    public string $userId;

    /** @var string */
    public string $bankSlug;

    /** @var int */
    public int $contractType;

    /** @var float */
    public float $sum;
}
