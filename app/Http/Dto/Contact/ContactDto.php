<?php

declare(strict_types=1);

namespace App\Http\Dto\Contact;

class ContactDto
{
    public ?string $id = null;
    public ?string $fio = null;
    public ?string $phone = null;
    public ?string $email = null;
    public ?string $ownerId = null;
    public ?string $personId = null;
    public ?string $position = null;
    public bool $removable = false;
}
