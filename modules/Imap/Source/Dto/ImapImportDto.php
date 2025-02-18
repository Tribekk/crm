<?php

namespace Modules\Imap\Source\Dto;

use Carbon\Carbon;

class ImapImportDto
{
    public string $from;
    public string $to;
    public Carbon|null $date = null;
    public string|null $subject = null;
    public string|null $body = null;
}
