<?php

declare(strict_types=1);


namespace App\Source\Amocrm\Dto;

/**
 * Class CreateLeadDto
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class CreateNoteDto
{
    public string $note_type = 'common';
    public string $entity_type = 'leads';
    public int $entity_id;
    public array $params = [];
    public ?int $responsible_user_id = null;

}
