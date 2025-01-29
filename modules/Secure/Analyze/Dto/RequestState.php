<?php

namespace Modules\Secure\Analyze\Dto;

/**
 * Class RequestState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class RequestState
{
    public bool $secure = false;

    public function __construct(
        public $time = null,
        public $status = null,
        public $response = null,
    )
    {
    }
}
