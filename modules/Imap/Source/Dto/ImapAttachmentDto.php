<?php

namespace Modules\Imap\Source\Dto;

class ImapAttachmentDto
{
    public function __construct(
        public string $title,
        public string $path
    )
    {
    }
}
