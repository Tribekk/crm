<?php

namespace Modules\Secure\Analyze\Dto;

/**
 * Class TestInfo
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class TestInfo
{
    public int $count = 0;
    public array $files = [];
    
    public function __construct()
    {
    }
}
