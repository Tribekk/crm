<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment;

use Illuminate\Support\Facades\Auth;

/**
 * Class AddCommentRequest
 *
 * @property-read array|null $prepareAttachments
 * @property-read string     $user_id
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UploadCommentRequest extends CreateCommentRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return !empty($this->comment) && $this->comment->user_id === Auth::user()->id;
    }

    public function rules(): array
    {
        return [
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['required', 'file', 'max:50000'],
        ];
    }
}
