<?php

namespace Modules\Monitoring\Service\Handlers;

use App\Mail\FakeMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail as IlluminateMail;

/**
 * Class CheckDbState
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class MailerCheck
{
    public static function handle()
    {
        try {
            IlluminateMail::send(new FakeMail(), [], function ($message) {
                $fromAddress = config( 'mail.from.address');
        
                $message->returnPath($fromAddress);
        
                $message->cc($fromAddress);
        
                $message->bcc($fromAddress);
        
                $message->replyTo($fromAddress);
            });
            return [
                'title' => 'Mail',
                'status' => ServiceStateEnum::STATUS_OK,
            ];
        } catch (\Exception $exception) {
            Log::error($exception);
            return [
                'title' => 'Mail',
                'status' => ServiceStateEnum::STATUS_ERROR,
            ];
        }
        
    }
}
