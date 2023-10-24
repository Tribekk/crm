<?php

namespace App\Service\HttpUserAgent\Fakes;

/**
 * Class HttpUserAgentFake
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class HttpUserAgentFake
{
    public static function getUserAgent()
    {
        return '';
    }
    
    public static function getIp()
    {
        return '255.255.255.255';
    }
    
    public static function getOs()
    {
        return "Test OS Platform";
    }
    
    public static function getBrowser()
    {
        return "Test Browser";
    }
    
    public static function getDeviceType()
    {
        return 'desktop';
    }
}
