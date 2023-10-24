<?php

declare(strict_types=1);

namespace App\Service\Bid\Chat\DTO;

class SigningDocumentDto
{
    public string $storedName;
    public string $originalName;
    public bool $isSigned = false;
}
