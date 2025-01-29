<?php

declare(strict_types=1);

namespace App\Http\Resources\ChatMessages;

use App\Models\Bids\BidMessage;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ChatMessagesResourceCollection extends ResourceCollection
{
    /**
     * @param $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        $result = [];

        /** @var BidMessage $chatMessage */
        foreach ($this->collection as $chatMessage) {
            $result[] = new ChatMessagesResource($chatMessage);
        }

        return $result;
    }
}
