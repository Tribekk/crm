<?php

namespace App\Notifications\Mail;

use App\Models\Bids\Bid;
use Illuminate\Notifications\Messages\MailMessage;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

class BidMailMessage extends MailMessage
{
    /** @var string */
    public $markdown = 'notifications::bid-email';

    /** @var string */
    public $actionText = 'Открыть заявку';

    /** @var string|null */
    public ?string $inn;

    /** @var string */
    public string $shortName;

    /** @var string|float */
    public string|float $execSum;

    /** @var int */
    public int $bgDays;

    /** @var string|UuidInterface */
    public string|UuidInterface $uuid;

    /** @var string|null */
    protected ?string $contactPhone = null;

    /** @var string|null */
    protected ?string $contactEmail = null;

    /** @var string|null */
    protected ?string $contactPosition = null;

    /** @var string|null */
    protected ?string $contactFio = null;

    /**
     * @param Bid   $bid
     * @param array $attr
     */
    public function __construct(
        protected Bid $bid,
        protected array $attr = []
    )
    {
        $this->uuid = Uuid::uuid7();
        $this->inn = $bid->principal->inn;
        $this->shortName = $bid->principal->short_name ?: $bid->principal->full_name ?: '';
        $this->execSum = $bid->exec_sum;
        $this->bgDays = $this->bid->bg_days;
        $this->actionUrl = ($attr['url'] ?? null) ? $attr['url']
            : config('app.url') . '/app/bids/' . $this->bid->id;
        $this->contactPhone = $attr['phone'] ?? null;
        $this->contactEmail = $attr['email'] ?? null;
        $this->contactPosition = $attr['position'] ?? null;
        $this->contactFio = $attr['fio'] ?? null;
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
                'contactPhone' => $this->contactPhone,
                'contactEmail' => $this->contactEmail,
                'contactPosition' => $this->contactPosition,
                'contactFio' => $this->contactFio,
            ]
        );
    }

}
