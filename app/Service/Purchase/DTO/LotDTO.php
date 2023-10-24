<?php

declare(strict_types=1);

namespace App\Service\Purchase\DTO;

/**
 * Class LotDTO
 *
 * @package App\Service\Purchase\DTO
 */
class LotDTO
{
    /** @var null|string $protocolNumber Номер протокола */
    public ?string $protocolNumber;
    
    /** @var string $purchaseNumberLot Номер лота */
    public string $purchaseNumberLot;
    
    /** @var float $price Сумма */
    public float $price;
    
    /** @var null|string $protocolDate Дата протокола итогов проведения электронного аукциона */
    public ?string $protocolDate;
    
    /** @var null|string $publishDate */
    public ?string $publishDate;
    
    /**
     * Приведение данных к DTO
     *
     * @param mixed $args
     */
    public function transform(mixed $args)
    {
        $this->protocolNumber = $args->ProtocolNumber ?? null;
        $this->price = (float)$args->price;
        $this->protocolDate = $args->protocolDate ?? null;
        $this->publishDate = $args->publishDate ?? null;
        $this->purchaseNumberLot = $args->purchaseNumber_lot;
    }
}
