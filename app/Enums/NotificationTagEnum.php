<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Models\DatabaseNotification;
use App\Notifications\Events\ResetPasswordNotification;
use App\Notifications\Events\YoCoinsAccruedNotification;
use App\Notifications\Events\YoCoinsDebitedNotification;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Notifications\Events\YoCoinsRefundedNotification;
use App\Notifications\Events\NewMessageInChatNotification;
use App\Http\Resources\Notification\NotificationResources;
use App\Notifications\Events\ChangeAgentStatusNotification;

/**
 * Class NotificationTagEnum
 * Типы уведомления
 *
 * @method static NotificationTagEnum TAG_ALL()
 * @method static NotificationTagEnum TAG_NEW_MESSAGE()
 * @method static NotificationTagEnum TAG_BID_STATUS()
 * @method static NotificationTagEnum TAG_BID_RELEASED()
 * @method static NotificationTagEnum TAG_ACT_GENERATE()
 * @method static NotificationTagEnum TAG_MAIN()
 * @method static NotificationTagEnum TAG_YOCOIN()
 *
 * @method static NotificationTagEnum from($value)
 *           
 * @package App\Enums
 */
class NotificationTagEnum extends Enum
{
    private const TAG_ALL = 'TagAll';
    private const TAG_NEW_MESSAGE = 'TagNewMessage';
    private const TAG_BID_STATUS = 'TagBidStatus';
    private const TAG_BID_RELEASED = 'TagBidReleased';
    private const TAG_ACT_GENERATE = 'TagActGenerate';
    private const TAG_MAIN = 'TagMain';
    private const TAG_YOCOIN = 'TagYoCoin';
    
    /**
     * @param string $notificationType
     *
     * @return \App\Enums\NotificationTagEnum
     */
    public static function getTagByNotification(string $notificationType): NotificationTagEnum
    {
        if ($notificationType === ChangeBidStatusNotification::class) {
            return self::TAG_BID_STATUS();
        }
        
        if ($notificationType === NewMessageInChatNotification::class) {
            return self::TAG_NEW_MESSAGE();
        }
    
        if ($notificationType === ChangeAgentStatusNotification::class || $notificationType === ResetPasswordNotification::class) {
            return self::TAG_MAIN();
        }
    
        if (in_array($notificationType, [YoCoinsAccruedNotification::class, YoCoinsDebitedNotification::class, YoCoinsRefundedNotification::class])) {
            return self::TAG_YOCOIN();
        }
        
        return self::TAG_ALL();
    }
}
