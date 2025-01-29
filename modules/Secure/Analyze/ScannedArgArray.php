<?php

namespace Modules\Secure\Analyze;

/**
 * Class ScannedArgArray
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedArgArray
{
    public string $name;
    public array $items = [];
    public array $rules = [];

    public function __construct()
    {
    }
}
