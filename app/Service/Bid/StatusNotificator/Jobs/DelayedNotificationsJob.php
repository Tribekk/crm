<?php

namespace App\Service\Bid\StatusNotificator\Jobs;

use App\Models\Bid;
use App\Models\DelayedNotification;
use App\Notifications\Events\DelayedChangeBidStatusNotification;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

class DelayedNotificationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Carbon $startedAt;
    
    private bool $isDelayedNotificationEnabled = false;

    public function __construct()
    {
        $this->startedAt = now();
        $this->isDelayedNotificationEnabled = Config::get('notifications.mail.bid_status_delayed');
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        if (!$this->isDelayedNotificationEnabled) {
            return;
        }
        
        $subQuery = DelayedNotification::query()
            ->selectRaw('distinct on (notifiable_id) id')
            ->where(function (Builder $query) {
                $query->whereNull('sent_at');
                $query->orWhere('repeatable', true);
            })
            ->where('notifiable_type', Bid::class)
            ->where('next_send_at', '<', now())
            ->groupBy(['id', 'notifiable_id'])
            ->orderByRaw('notifiable_id, threshold_in_minutes desc, id');

        $query = DelayedNotification::query()
            ->whereIn('id', $subQuery);

        $query->chunk(100, function (Collection $collection) {
            /** @var DelayedNotification $delayedNotification */
            foreach ($collection as $delayedNotification) {
                $this->dispatchNotification($delayedNotification);
            }
        });
    }

    private function dispatchNotification(DelayedNotification $delayedNotification): void
    {
        /** @var Bid $bid */
        $bid = $delayedNotification->notifiable;
        $bid->notify(new DelayedChangeBidStatusNotification($delayedNotification));

        $delayedNotification->sent_at = now();

        # Если остались уведомления с меньшим интервалом и с флагом repeatable, то нужно сбросить этот флаг для них
        $this->resetPreviousRepeatableNotifications($delayedNotification);

        if ($delayedNotification->repeatable) {
            $delayedNotification->next_send_at = $this->startedAt->addMinutes($delayedNotification->threshold->toMinutes());
        }
        $delayedNotification->save();
    }

    private function resetPreviousRepeatableNotifications(DelayedNotification $delayedNotification): void
    {
        DelayedNotification::query()
            ->where('threshold_in_minutes', '<', $delayedNotification->threshold_in_minutes)
            ->where('notifiable_id', $delayedNotification->notifiable_id)
            ->where('notifiable_type', $delayedNotification->notifiable_type)
            ->where('notifiable_status', $delayedNotification->notifiable_status)
            ->where('repeatable', true)
            ->update(['repeatable' => false]);
    }

}
