<?php

namespace App\Listeners\Auth;

use App\Events\BidSync;
use App\ActivityEvents\UserEvent;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Log;
use Modules\Telegram\Logger\Template\CriticalTgTemplate;
use Modules\Telegram\Logger\Template\Sales\AuthBlockedAgentTemplate;

class LogFailedAuthenticationAttempt
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param Failed $event
     *
     * @return void
     */
    public function handle(Failed $event)
    {
        $user = $event->user;
        if ($user === null) {
            $user = User::query()->where('email', '=', $event->credentials['email'])->first();
        }
        UserEvent::authFailed(
            $event->credentials['email'],
            $event->credentials['password'],
            $user
        );
    }
}
