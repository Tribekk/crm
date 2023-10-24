<?php

namespace Modules\Secure\Analyze\Dto;

/**
 * Class UploadFile
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class UploadFile
{
    public function __construct(
        public ?string $name,
        public ?string $contents,
        public ?string $filename,
    )
    {
    }
}
