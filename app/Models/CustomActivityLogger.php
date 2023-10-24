<?php

namespace App\Models;

use App\Service\HttpUserAgent\Facades\HttpUserAgent;
use App\Service\HttpUserAgent\MobileDetect;
use Spatie\Activitylog\ActivityLogger;
use Spatie\Activitylog\Contracts\Activity as ActivityContract;

/**
 * @property string $ip
 * @property string $device_os
 * @property string $device_type
 * @property string $browser_name
 * @property string $user_agent
 */
class CustomActivityLogger extends ActivityLogger
{
    public function log(string $description): ?ActivityContract
    {
        if ($this->logStatus->disabled()) {
            return null;
        }
        
        $activity = $this->activity;

        $detect = new MobileDetect();
        
        $activity->ip = \Request::getClientIp();
        $activity->device_os = HttpUserAgent::getOs();
        $activity->device_type = HttpUserAgent::getDeviceType();
        $activity->browser_name = $detect->getBrowserName();
        $activity->user_agent = $detect->getUserAgent();
        
        $activity->description = $this->replacePlaceholders(
            $activity->description ?? $description,
            $activity
        );
        
        if (isset($activity->subject) && method_exists($activity->subject, 'tapActivity')) {
            $this->tap([$activity->subject, 'tapActivity'], $activity->event ?? '');
        }
        
        $activity->save();
        
        $this->activity = null;
        
        return $activity;
    }
}
