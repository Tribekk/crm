<?php

namespace App\Http\Requests\Bid\Discussion;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property array<array{base64: string, name: string}> $list            - список документов
 * @property array                                      $certificateInfo - данные сертификата
 * @property int                                        $messageId       - id сообщения(на стороне yorobot), в котором подписываются файлы
 */
class SaveDiscussionSignedDocumentsRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'list' => ['required', 'array'],
            'certificateInfo' => ['required', 'array'],
            'messageId' => ['required', 'int'],
        ];
    }

}
