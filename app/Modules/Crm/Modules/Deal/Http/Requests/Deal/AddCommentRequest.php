<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Modules\Deal\Dto\CommentDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Class AddCommentRequest
 *
 * @property-read string     $message
 * @property-read array|null $prepareAttachments
 * @property-read string     $user_id
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AddCommentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['required', 'file', 'max:20000'],
        ];
    }

    /**
     * Prepare inputs for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $files = [];

        /** @var UploadedFile $file */
        foreach ($this->attachments ?? [] as $attachment) {
            $file = [
                'originalBaseName' => $attachment->getClientOriginalName(),
                'content' => $attachment->getContent()
            ];
            $files[] = $file;
        }

        $this->merge([
            'user_id' => auth()->user()->id,
            'prepareAttachments' => $files
        ]);
    }
}
