<?php

namespace App\Service\Bid\Dto;

/**
 * Филиалы
 */
class AffiliateDto
{
    /**
     * Инн
     *
     * @var string
     */
    public string $inn;
    /**
     * Название
     *
     * @var null|string
     */
    public ?string $name = null;
}
