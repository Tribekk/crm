<?php

namespace App\Service\HttpUserAgent\Facades;

use Illuminate\Support\Facades\Facade;
use App\Service\HttpUserAgent\Fakes\HttpUserAgentFake;

/**
 * Class HttpUserAgent
 *
 * @method static getUserAgent()
 * @method static getIp()
 * @method static getOs()
 * @method static getBrowser()
 * @method static getDeviceType()
 *
 * @package App\Service\HttpUserAgent\Facades
 * @see     \App\Service\HttpUserAgent\UserAgent
 */
class HttpUserAgent extends Facade
{
    /**
     * @return \App\Service\HttpUserAgent\Fakes\HttpUserAgentFake
     */
    public static function fake(): HttpUserAgentFake
    {
        static::swap($fake = new HttpUserAgentFake());
        
        return $fake;
    }
    
    /**
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return HttpUserAgent::class;
    }
}
