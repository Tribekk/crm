<?php

declare(strict_types=1);

namespace App\Http\Resources\ChatMessages;

use App\Models\Bids\BidMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatMessagesResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var User|null $user */
        $user = auth()->user() ?? null;

        /** @var BidMessage $chatMessage */
        $chatMessage = $this->resource;

        $result = [];

        $result['id'] = $chatMessage->id;
        $result['user_id'] = $chatMessage->user_id;
        $result['message_text'] = $chatMessage->message_text;
        $result['files_attached'] = $chatMessage->files_attached;
        $result['is_signing'] = $chatMessage->is_signing;
        $result['created_at'] = $chatMessage->created_at;
        $result['is_viewed'] = !$user
            || $user->id === $chatMessage->user_id
            || in_array($user->id, $chatMessage->viewed_users ?? []);

        return $result;
    }

}
