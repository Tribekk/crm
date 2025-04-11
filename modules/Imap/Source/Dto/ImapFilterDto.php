<?php

namespace Modules\Imap\Source\Dto;

use Carbon\Carbon;

class ImapFilterDto
{
    public function __construct(
        public string $email,
        public Carbon $since,
        public Carbon|null $before = null
    )
    {
    }

    public function getHash(): string
    {
        return md5(join('+', array(
            $this->email,
            $this->since->format('d.m.Y'),
            !empty($this->before) ? $this->before->format('d.m.Y') : ''
        )));
    }
}
