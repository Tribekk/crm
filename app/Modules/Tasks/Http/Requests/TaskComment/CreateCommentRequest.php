<?php

namespace App\Modules\Tasks\Http\Requests\TaskComment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Class AddCommentRequest
 *
 * @property-read string     $message
 * @property-read array|null $prepareAttachments
 * @property-read string     $userId
 *
 * @package App\Modules\Tasks\Http\Requests\TaskComment
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateCommentRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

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
            'userId' => auth()->user()->id,
            'prepareAttachments' => $files
        ]);
    }
}
