<?php

declare(strict_types=1);

namespace App\Http\Requests\Notification;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateRequest
 * @property-read string $search
 * @property-read string $tag
 * @property-read int    $offset
 * @property-read int    $count
 *
 * @package App\Http\Requests\Device
 */
class IndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'search' => 'nullable|sometimes|string',
            'tag' => 'nullable|sometimes|string',
            'offset' => 'nullable|sometimes|int',
            'count' => 'nullable|sometimes|int',
        ];
    }
}
