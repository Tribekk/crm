<?php

namespace Modules\Sipuni\Source\Dto;

use Carbon\Carbon;

class SipuniExportDto
{
    public string $sipuniId;
    public string $type;
    public string $status;
    public Carbon $date;
    public string $scheme;
    public string $from;
    public string $to;
    public string $toAnswer;
    public int $callDuration;
    public int $conversationDuration;
    public int $responseTime;
    public string|null $label = null;
    public string|null $initiator = null;
    public bool $isNewClient = false;
}
