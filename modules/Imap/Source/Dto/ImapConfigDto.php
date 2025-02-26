<?php

namespace Modules\Imap\Source\Dto;

class ImapConfigDto
{
    public function __construct(
        public string $pathToAttachments
    )
    {
    }
}
