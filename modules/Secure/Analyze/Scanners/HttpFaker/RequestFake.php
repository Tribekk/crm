<?php

namespace Modules\Secure\Analyze\Scanners\HttpFaker;

/**
 * Class RequestFake
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class RequestFake
{
    public string $uri;
    public string $type;
    public array $body;
}
