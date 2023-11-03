<?php

namespace App\Service\Bid\Notification;

use Illuminate\Support\Collection;

class NotificationStatusesAdapter
{

    public function __construct(
        private readonly array $statuses = []
    )
    {
    }

    /**
     * Возвращает одномерный массив со статусами
     * 
     * @return array
     */
    public function apply(): array
    {
        $collection = new Collection($this->statuses);

        $hasBooleans = $collection->contains(fn($item) => is_bool($item));

        if ($hasBooleans) {

            $result = [];
            foreach ($this->statuses as $status => $isEnabled) {
                if ($isEnabled) {
                    $result[] = $status;
                }
            }

            return $result;

        }

        return $this->statuses;
    }
}
