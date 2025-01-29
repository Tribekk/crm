<?php

namespace App\Crm\Modules\Deal\Listeners;

use App\Crm\Modules\Deal\Events\LoggableEventInterface;
use App\Helpers\Helper;
use BackedEnum;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use stdClass;

class LogEvent
{
    public function handle(LoggableEventInterface $event): void
    {
        $event->getEventable()->events()->create($this->buildData($event));
    }

    public function buildData(LoggableEventInterface $event): array
    {
        $model = $event->getEventable();

        $content = $event->getContent();

        if (empty($content)) {
            $initialState = $this->prepareData($model->getOriginal());
            if (!empty($initialState)) {
                $currentState = $this->prepareData($model->toArray());
                $diff = Helper::diffResult($initialState, $currentState);
                $content = $diff;
                logger('foo', compact('initialState', 'currentState', 'diff'));
            }
        }


        return ['event' => $event->getSlug(), 'user_id' => $event->userId, 'content' => $content];
    }

    private function prepareData(mixed $data): array
    {
        return collect($data)->filter(function ($item, $key) {
            return !in_array($key, ['created_at', 'updated_at']);
        })->map(function ($item, $key) {
            if (is_array($item)) {
                return $item;
            }
            if ($item instanceof Carbon) {
                return $item->toString();
            }
            if ($item instanceof stdClass) {
                return (array)$item;
            }
            if ($item instanceof Arrayable) {
                return $item->toArray();
            }
            if ($item instanceof BackedEnum) {
                return $item->value;
            }
            if (is_object($item)) {
                return (array)$item;
            }
            return $item;
        })->toArray();
    }
}
