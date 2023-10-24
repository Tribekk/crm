<?php

namespace App\Service\Notes\Dto;

/**
 * Создание заметки
 */
class CreateNoteDto
{
    public string $message;
    public string $subjectType;
    public string $subjectId;
    public ?string $userId = null;
}
