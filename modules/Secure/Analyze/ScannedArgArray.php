<?php

namespace Modules\Secure\Analyze;

use Illuminate\Support\Arr;
use Modules\Secure\Analyze\Dto\TestInfo;
use Modules\Secure\Analyze\Dto\RequestState;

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
