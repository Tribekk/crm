<?php

namespace App\Notifications\Mail;

use App\Models\Bids\Bid;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class BidMailMessage extends MailMessage
{

    public $markdown = 'notifications::bid-email';
    public $actionText = 'Открыть заявку';

    public string $inn;
    public string $shortName;
    public string $execSum;
    public int $bgDays;
    public string $event = 'undefined';
    public string $uuid;

    /**
     * @param Bid $bid
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function __construct(
        protected Bid $bid,
    )
    {
        $this->uuid = \Ramsey\Uuid\Uuid::uuid7();
        $this->inn = $bid->principal->inn;
        $this->shortName = $bid->principal->short_name ?: $bid->principal->full_name ?: '';
        $this->execSum = $bid->exec_sum;
        $this->bgDays = $this->bid->bg_days;
        $this->with(['mailUUid' => $this->uuid]);
        $this->metadata('X-MAILER-STATS-SUBJECT-ID', $this->bid->id);
        $this->metadata('X-MAILER-STATS-SUBJECT-CLASS', Bid::class);
        $this->metadata('X-MAILER-STATS-MAIL-CLASS', $this::class);
        $this->metadata('X-MAILER-STATS-UUID', $this->uuid);


        $this->outroLines = ['Узнать результат по клиенту можно по кнопке/ссылке ниже'];

        $this->setUtmInActionUrl();
        Log::debug('insert mail uuid <img src="' . config('app.url') . '/__mails/opened/' . $this->uuid . '" />');
        $this->with(new HtmlString('<img src="' . config('app.url') . '/__mails/opened/' . $this->uuid . '" />'));
    }

    public function setEvent(string $event)
    {
        $this->event = $event;
        $this->setUtmInActionUrl();
    }

    public function setUtmInActionUrl()
    {
        $this->actionUrl = $this->getUrl() . '?utm_source=e-mail&utm_medium=pochta&utm_campaign=site&utm_content=button&utm_term=bid.' . $this->event . '&mailUUid=' . $this->uuid;
    }

    public function getUrl(): string
    {
        return config('app.front_url') . '/bids/' . $this->bid->id;
    }

    public function toArray(): array
    {
        return array_merge(
            parent::toArray(),
            [
                'inn' => $this->inn,
                'shortName' => $this->shortName,
                'execSum' => $this->execSum,
                'bgDays' => $this->bgDays,
            ]
        );
    }

}
