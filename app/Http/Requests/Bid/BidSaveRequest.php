<?php

namespace App\Http\Requests\Bid;

use App\Models\Bids\Bid;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class BidSaveRequest extends FormRequest
{

    /**
     * @return bool
     */
    public function authorize(): bool
    {
        /** @var Bid $bid */
        $bid = $this->route('bid');

        /** @var User $user */
        $user = auth()->user();

        /*$isSaveAllowed = $user->can('modifyQuestionnaire', $bid);

        if (!$isSaveAllowed) {
            Log::warning(
                sprintf('Заявка %d. Попытка обновить анкету в статусе %d. Пользователь %s', $bid->id, $bid->status, $user->email)
            );
        }

        return $isSaveAllowed;*/
        return true;
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [];
    }

}
