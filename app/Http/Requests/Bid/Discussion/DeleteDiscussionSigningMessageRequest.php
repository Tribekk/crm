<?php

namespace App\Http\Requests\Bid\Discussion;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property int $messageId       - id сообщения(на стороне yorobot), в котором подписываются файлы
 */
class DeleteDiscussionSigningMessageRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'messageId' => ['required', 'int'],
        ];
    }

}
