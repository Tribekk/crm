<?php

declare(strict_types=1);

namespace App\Repository\Agent\DTO;

class UpdateAgent
{
    public ?int $id = null;
    public ?string $inn = null;
    public ?string $kpp = null;
    public ?int $status = null;
    public ?string $phone = null;
    public ?string $shortName = null;
    public ?string $fullName = null;
    public ?string $address = null;
    public ?string $bankBik = null;
    public ?string $bankName = null;
    public ?string $accountNumber = null;
    public ?string $bankAccountNumber = null;
    public ?string $taxationSystem = null;
    public ?string $lastName = null;
    public ?string $firstName = null;
    public ?string $middleName = null;
    public ?string $position = null;
    public ?string $basedOn = null;
    public ?string $birthDate = null;
    public ?string $comment = null;
    public ?string $banks = null;
    public ?string $products = null;
    public ?string $site = null;
    public ?string $monthSum = null;
    public ?array $tags = null;
    public ?string $registrationDate = null;
    
}
