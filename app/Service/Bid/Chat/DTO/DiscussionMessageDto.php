<?php

namespace App\Service\Bid\Chat\DTO;

class DiscussionMessageDto
{
    public string $date;
    /** @var array<array{storedName: string, originalName: string, isSigned: bool}> $files */
    public array $files = [];
    public string $fio;
    public string $message;
    public string $userId;
    public array $viewedUsers = [];
}
