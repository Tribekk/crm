<?php

namespace Modules\Secure\Analyze;

use Illuminate\Support\Arr;
use Modules\Secure\Analyze\Dto\TestInfo;
use Modules\Secure\Analyze\Dto\RequestState;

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
