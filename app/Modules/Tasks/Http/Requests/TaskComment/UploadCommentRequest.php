<?php

namespace App\Modules\Tasks\Http\Requests\TaskComment;

use Illuminate\Support\Facades\Auth;

/**
 * Class AddCommentRequest
 *
 * @property-read array|null $prepareAttachments
 * @property-read string     $userId
 *
 * @package App\Modules\Tasks\Http\Requests\TaskComment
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
