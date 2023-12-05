<?php

namespace Modules\MailStat\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\SignLinkSend;
use App\Models\MailSend;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Notifications\Events\NewMessageInChatNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    /**
     */
    public function send(Request $request)
    {

        try {
            $bid = \App\Models\Bid::find(220715);
            Mail::to('yzen.dev@gmail.com')->send(new SignLinkSend($bid, 'https://lk.yofin.ru/'));
            
            $bid->notify(new  NewMessageInChatNotification($bid, 'test message'));
            $bid->notify(new ChangeBidStatusNotification($bid));
            dd('sent');
        } catch (\Throwable $e) {
            dd($e);
        }
    }

    /**
     */
    public function isOpened($mailUUid, Request $request)
    {
        $mail = MailSend::find($mailUUid);
        $mail->is_opened = true;
        if ($mail->opened_at === null) {
            $mail->opened_at = Carbon::now();
        }

        if ($mail->count_opened === null) {
            $mail->count_opened = 1;
        } else {
            $mail->count_opened++;
        }

        $mail->last_opened_at = Carbon::now();
        $mail->save();
        

        return response(file_get_contents(__DIR__ . '/../../assets/pixel.gif'))
            ->header('content-type', 'image/gif');
    }
}
