<?php

namespace Modules\Imap\Source\Dto;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class ImapImportDto
{
    public string $id;
    public string $from;
    public string $to;
    public Carbon|null $date = null;
    public string|null $subject = null;
    public string|null $body = null;
    public Collection $attachments;

    public function __construct()
    {
        $this->attachments = new Collection();
    }
}
