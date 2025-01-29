<?php

namespace Modules\Secure\Analyze;

/**
 * Class ScannedArg
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedArg
{
    public string $name;
    public string $class;
    public array $types = [];
    public array $rules = [];

    public function __construct()
    {
    }
}
