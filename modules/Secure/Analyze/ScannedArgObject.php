<?php

namespace Modules\Secure\Analyze;

use Illuminate\Support\Arr;
use Modules\Secure\Analyze\Dto\TestInfo;
use Modules\Secure\Analyze\Dto\RequestState;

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
