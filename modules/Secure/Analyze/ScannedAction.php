<?php

namespace Modules\Secure\Analyze;

use Illuminate\Support\Arr;
use Modules\Secure\Analyze\Dto\TestInfo;
use Modules\Secure\Analyze\Dto\RequestState;

/**
 * Class GenericRoute
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ScannedAction
{
    public array $badPractice = [];
    public string $code;
    public string $phpDoc;
    public string $description;
    public array $throws;
    
    /** @var array<\App\Enums\RouteRules\UserType> */
    public array $roles = [];
    public array $permissions = [];
    
    public function __construct() {
    }
}
