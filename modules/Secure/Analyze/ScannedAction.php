<?php

namespace Modules\Secure\Analyze;

use App\Enums\RouteRules\UserType;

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

    /** @var array<UserType> */
    public array $roles = [];
    public array $permissions = [];

    public function __construct()
    {
    }
}
