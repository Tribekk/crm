<?php

namespace App\Source\Purchase\Dto;

class PurchaseDto
{
    public string $link;
    public string|null $number = null;
    public float|null $price = null;
    public string|null $subject = null;
    public BeneficiaryDto|null $beneficiary = null;
}
