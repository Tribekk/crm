<?php

declare(strict_types=1);

namespace App\Service\Bid\Dto\Create;

class CustomerDTO
{
    public string $inn;
    public ?string $address = null;
    public ?float $finalPrice = null;
    public ?string $fullName = null;
    public ?string $kpp = null;
    public ?string $ogrn = null;
    public ?float $startPrice = null;
    public ?string $dateOutput = null;
    public ?string $dateFinish = null;
    public ?float $execSum = null;
    public ?int $regionCode = null;
}
