<?php

namespace Modules\Secure\Analyze;

/**
 * Class ScannedObject
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedArgObject
{
    public string $name;
    public array $fields = [];
    public array $rules = [];

    public function __construct()
    {
    }
}
