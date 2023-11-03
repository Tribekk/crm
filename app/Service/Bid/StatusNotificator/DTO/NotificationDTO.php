<?php

namespace App\Service\Bid\StatusNotificator\DTO;

use App\Enums\DelayedNotificationChannelEnum;
use App\Enums\DelayedNotificationThresholdEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class NotificationDTO implements Arrayable
{
    use ArrayableDTO;

    public function __construct(
        /**
         * @var array<DelayedNotificationChannelEnum>
         */
        public array                             $channels = [],
        public ?DelayedNotificationThresholdEnum $threshold = null,
        public bool                              $repeatable = false,
    )
    {
    }

    public function shouldRunImmediately(): bool
    {
        return $this->threshold === null;
    }

    public function asMail(): self
    {
        $this->channels[] = DelayedNotificationChannelEnum::MAIL();
        return $this;
    }

    public function asPush(): self
    {
        $this->channels[] = DelayedNotificationChannelEnum::PUSH();
        return $this;
    }

    public function repeatable(): self
    {
        $this->repeatable = true;
        return $this;
    }
    
    public static function inTwoHours(): self
    {
        return new self ([], DelayedNotificationThresholdEnum::HOURS_2());
    }

    public static function immediate(): self
    {
        return new self ();
    }
    
    public static function inSixHours(): self
    {
        return new self ([], DelayedNotificationThresholdEnum::HOURS_6());
    }
    
    public static function inTwentyFourHours(): self
    {
        return new self ([], DelayedNotificationThresholdEnum::HOURS_24());
    }
    
    public static function inThreeDays(): self
    {
        return new self ([], DelayedNotificationThresholdEnum::DAYS_3());
    }
    
    public static function inNineDays(): self
    {
        return new self ([], DelayedNotificationThresholdEnum::DAYS_9());
    }
    
    public static function inTwentyNineDays(): self
    {
        return new self ([], DelayedNotificationThresholdEnum::DAYS_29());
    }
}
