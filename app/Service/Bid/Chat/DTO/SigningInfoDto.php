<?php

declare(strict_types=1);

namespace App\Service\Bid\Chat\DTO;

class SigningInfoDto
{
    public bool $isSigning = false;
    public ?string $messageId = null;
    /**
     * @var SigningDocumentDto[]
     */
    public array $documents = [];
}
