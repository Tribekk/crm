<?php

namespace Modules\MailStat;

use App\Mail\SignLinkSend;
use App\Models\MailSend;
use Carbon\Carbon;
use Closure;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Modules\Profiler\Service\Profiler;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Support\ServiceProvider as IlluminateServiceProvider;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Mime\Address;

/**
 * Class ServiceProvider
 *
 * @package Modules\Profiler;
 */
class ServiceProvider extends IlluminateServiceProvider
{

    public function register(): void
    {
        //$this->mergeConfigFrom(__DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'profiler.php', 'profiler');

        $this->loadMigrationsFrom([
            __DIR__ . DIRECTORY_SEPARATOR . 'migrations',
        ]);


        Route::prefix('__mails')
            ->group(__DIR__ . '/routes/api.php');

        Mailable::macro('injectSubject', function ($id, $class) {
            /** @var Mailable $this */
            $this->metadata('X-MAILER-STATS-SUBJECT-ID', $id);
            $this->metadata('X-MAILER-STATS-SUBJECT-CLASS', $class);
            $this->metadata('X-MAILER-STATS-MAIL-CLASS', $this::class);
            return $this;
        });


        app()->events->listen(MessageSending::class, function (MessageSending $mail) {
            preg_match('/__mails\/opened\/(.*)"/', $mail->message->getHtmlBody(), $match);
            if (empty($match)) {
                Log::warning('MessageSending: Письмо без uuid', [
                    $mail,
                    $mail->message->getHeaders(),
                    $mail->message->getHtmlBody()
                ]);
                return;
            }
            $uuid = $match[1];
            $mail->message->getHeaders()->addHeader('X-MAILER-STATS-UUID', $uuid);
        });
        
        app()->events->listen(MessageSent::class, function (MessageSent $mail) {
            preg_match('/__mails\/opened\/(.*)"/', $mail->message->getHtmlBody(), $match);
            if (empty($match)) {
                if ($mail->message->getHeaders()->get('x-metadata-x-mailer-stats-uuid') !== null){
                    $uuid = $mail->message->getHeaders()->get('x-metadata-x-mailer-stats-uuid')->getBodyAsString();
                }
            }else{
                $uuid = $match[1];
            }

            if (empty($match)) {
                Log::warning('MessageSent: Письмо без uuid', [
                    $mail,
                    $mail->message->getHeaders(),
                    $mail->message->getHtmlBody()
                ]);
                return;
            }
            
            $subjectId = null;
            $subjectClass = null;
            $mailClass = null;
            if ($mail->message->getHeaders()->get('x-metadata-x-mailer-stats-subject-id') !== null){
                $subjectId = $mail->message->getHeaders()->get('x-metadata-x-mailer-stats-subject-id')->getBodyAsString();
            }
            if ($mail->message->getHeaders()->get('x-metadata-x-mailer-stats-subject-class') !== null){
                $subjectClass = $mail->message->getHeaders()->get('x-metadata-x-mailer-stats-subject-class')->getBodyAsString();
            }
            if ($mail->message->getHeaders()->get('x-metadata-x-mailer-stats-mail-class') !== null){
                $mailClass = $mail->message->getHeaders()->get('x-metadata-x-mailer-stats-mail-class')->getBodyAsString();
            }

            $newMainSent = new MailSend();
            $newMainSent->uuid = $uuid;
            $newMainSent->mail_class = $mailClass;
            $newMainSent->subject_id = $subjectId;
            $newMainSent->subject_type = $subjectClass;
            $newMainSent->title = $mail->message->getSubject();
            $newMainSent->message_id = $mail->sent->getMessageId();
            //$newMainSent->content = $mail->message->getHtmlBody();
            $converMailArray = function ($mails) {

                $addresses = [];
                /** @var Address $address */
                foreach ($mails as $address) {
                    if ($address->getAddress() !== '') {
                        $addresses [] = $address->getAddress();
                    }
                }
                return $addresses;
            };
            
            $newMainSent->from = $converMailArray($mail->message->getFrom());
            $newMainSent->reply_to = $converMailArray($mail->message->getReplyTo());
            $newMainSent->to = $converMailArray($mail->message->getTo());
            $newMainSent->cc = $converMailArray($mail->message->getCc());
            $newMainSent->bcc = $converMailArray($mail->message->getBcc());
            $newMainSent->is_sent = true;
            $newMainSent->sent_at = Carbon::now();
            $newMainSent->save();
        });
    }

}
